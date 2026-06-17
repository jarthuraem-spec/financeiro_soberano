<?php

namespace App\Services\NfSe;

use App\Models\Estabelecimento;
use App\Models\NfSe;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use SoapClient;
use SoapFault;

/**
 * Integração com o Web Service NFS-e Guarulhos.
 * Sistema GINFES / Intersector.
 *
 * URLs (verificar no portal da prefeitura — podem mudar):
 * Produção:    https://issgru.guarulhos.sp.gov.br/webservice/index.php
 * Homologação: https://issgru-hml.guarulhos.sp.gov.br/webservice/index.php
 *
 * O GINFES usa ABRASF adaptado com autenticação por usuário/senha no cabeçalho SOAP.
 */
class GuarulhosNfSeService implements NfSeServiceInterface
{
    private Estabelecimento $est;
    private XmlBuilderAbrasf $builder;
    private array $cert = [];

    public function __construct(Estabelecimento $est)
    {
        $this->est     = $est;
        $this->builder = new XmlBuilderAbrasf();
        $this->cert    = $this->carregarCertificado();
    }

    public function enviar(NfSe $nfse): array
    {
        try {
            $xml = $this->builder->buildLoteRps($nfse, $this->est, $this->cert);
            $nfse->update(['xml_rps' => $xml]);

            $resposta = $this->chamarWs('RecepcionarLoteRps', ['xml' => $xml]);
            return $this->parsarRespostaEnvio($resposta);
        } catch (SoapFault $e) {
            return ['ok' => false, 'mensagem' => 'Erro SOAP GRU: ' . $e->getMessage(), 'xml_retorno' => null];
        } catch (\Throwable $e) {
            return ['ok' => false, 'mensagem' => $e->getMessage(), 'xml_retorno' => null];
        }
    }

    public function cancelar(NfSe $nfse, string $motivo): array
    {
        try {
            $xml      = $this->builder->buildCancelamento($nfse, $this->est, $motivo, $this->cert);
            $resposta = $this->chamarWs('CancelarNfse', ['xml' => $xml]);
            $xmlStr   = is_object($resposta) ? (string)$resposta : (string)$resposta;
            return ['ok' => true, 'xml_retorno' => $xmlStr, 'mensagem' => null];
        } catch (\Throwable $e) {
            return ['ok' => false, 'mensagem' => $e->getMessage(), 'xml_retorno' => null];
        }
    }

    public function consultar(NfSe $nfse): array
    {
        return ['ok' => false, 'mensagem' => 'Consulta não implementada para Guarulhos.', 'xml_retorno' => null];
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Privados
    // ─────────────────────────────────────────────────────────────────────────

    private function chamarWs(string $metodo, array $params)
    {
        $homologacao = $this->est->ambiente_nfse === 'HOMOLOGACAO';
        $baseUrl = $homologacao
            ? 'https://issgru-hml.guarulhos.sp.gov.br/webservice/index.php'
            : 'https://issgru.guarulhos.sp.gov.br/webservice/index.php';

        $login = $this->est->login_prefeitura ?? '';
        $senha = $this->est->senha_prefeitura ?? ''; // já decryptado pelo accessor do model

        $opts = [
            'trace'        => true,
            'exceptions'   => true,
            'cache_wsdl'   => WSDL_CACHE_BOTH,
            'login'        => $login,
            'password'     => $senha,
            'stream_context'=> stream_context_create([
                'ssl' => [
                    'verify_peer'      => false,
                    'verify_peer_name' => false,
                    'allow_self_signed'=> true,
                ],
                'http' => [
                    'header' => 'Authorization: Basic ' . base64_encode("{$login}:{$senha}"),
                ],
            ]),
        ];

        if (!empty($this->cert['pkcs12_path'])) {
            $opts['local_cert'] = $this->cert['pkcs12_path'];
            if (!empty($this->cert['senha'])) {
                $opts['passphrase'] = $this->cert['senha'];
            }
        }

        $client = new SoapClient($baseUrl . '?wsdl', $opts);
        return $client->$metodo($params);
    }

    private function parsarRespostaEnvio($resposta): array
    {
        $xmlStr = is_object($resposta) ? (string)$resposta : (string)$resposta;
        $doc = new \DOMDocument();
        if (!@$doc->loadXML($xmlStr)) {
            return ['ok' => false, 'mensagem' => 'Resposta inválida.', 'xml_retorno' => $xmlStr];
        }
        $erros = $doc->getElementsByTagName('Erro');
        if ($erros->length > 0) {
            $msgs = [];
            for ($i = 0; $i < $erros->length; $i++) {
                $d = $erros->item($i)->getElementsByTagName('Descricao')->item(0);
                $msgs[] = $d ? $d->nodeValue : 'Erro';
            }
            return ['ok' => false, 'mensagem' => implode(' | ', $msgs), 'xml_retorno' => $xmlStr];
        }
        $proto  = $doc->getElementsByTagName('Protocolo');
        $situac = $doc->getElementsByTagName('Situacao');
        return [
            'ok'         => true,
            'protocolo'  => $proto->length > 0  ? $proto->item(0)->nodeValue  : null,
            'situacao'   => $situac->length > 0 ? $situac->item(0)->nodeValue : null,
            'xml_retorno'=> $xmlStr,
            'mensagem'   => null,
        ];
    }

    private function carregarCertificado(): array
    {
        if (empty($this->est->certificado_digital_path)) {
            return [];
        }
        $pfxPath = storage_path('app/' . $this->est->certificado_digital_path);
        if (!file_exists($pfxPath)) {
            return [];
        }
        $senha      = $this->est->senha_certificado
            ? Crypt::decryptString($this->est->senha_certificado)
            : '';
        $pfxContent = file_get_contents($pfxPath);
        $certs      = [];
        if (!openssl_pkcs12_read($pfxContent, $certs, $senha)) {
            return [];
        }
        return array_merge($certs, ['pkcs12_path' => $pfxPath, 'senha' => $senha]);
    }
}
