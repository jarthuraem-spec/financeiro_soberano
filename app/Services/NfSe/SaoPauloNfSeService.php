<?php

namespace App\Services\NfSe;

use App\Models\Estabelecimento;
use App\Models\NfSe;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use SoapClient;
use SoapFault;

/**
 * Integração com o Web Service ISS-SP (São Paulo ABRASF 2.03).
 * URL Produção:    https://nfe.prefeitura.sp.gov.br/ws/lotenfsev2.asmx
 * URL Homologação: https://nfehml.prefeitura.sp.gov.br/ws/lotenfsev2.asmx
 */
class SaoPauloNfSeService implements NfSeServiceInterface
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

            $resposta = $this->chamarWs('EnviarLoteRpsSincrono', ['xml' => $xml]);
            return $this->parsarRespostaEnvio($resposta);
        } catch (SoapFault $e) {
            Log::error('NFS-e SP SoapFault: ' . $e->getMessage());
            return ['ok' => false, 'mensagem' => 'Erro SOAP: ' . $e->getMessage(), 'xml_retorno' => null];
        } catch (\Throwable $e) {
            Log::error('NFS-e SP: ' . $e->getMessage());
            return ['ok' => false, 'mensagem' => $e->getMessage(), 'xml_retorno' => null];
        }
    }

    public function cancelar(NfSe $nfse, string $motivo): array
    {
        try {
            $xml      = $this->builder->buildCancelamento($nfse, $this->est, $motivo, $this->cert);
            $resposta = $this->chamarWs('CancelarNfse', ['xml' => $xml]);
            return $this->parsarRespostaCancelamento($resposta);
        } catch (\Throwable $e) {
            return ['ok' => false, 'mensagem' => $e->getMessage(), 'xml_retorno' => null];
        }
    }

    public function consultar(NfSe $nfse): array
    {
        try {
            $cnpjLimpo = preg_replace('/\D/', '', $this->est->cnpj);
            $im        = preg_replace('/\D/', '', $this->est->im ?? '');
            $ibge      = preg_replace('/\D/', '', $this->est->municipio_ibge ?? '3550308');

            $xml  = '<?xml version="1.0" encoding="UTF-8"?>';
            $xml .= '<ConsultarNfseServicoPrestadoEnvio xmlns="http://www.abrasf.org.br/nfse.xsd">';
            $xml .=   '<Prestador><CpfCnpj><Cnpj>' . $cnpjLimpo . '</Cnpj></CpfCnpj>';
            $xml .=   '<InscricaoMunicipal>' . $im . '</InscricaoMunicipal></Prestador>';
            $xml .=   '<NumeroNfse>' . $nfse->numero_nfse . '</NumeroNfse>';
            $xml .=   '<CodigoMunicipio>' . $ibge . '</CodigoMunicipio>';
            $xml .= '</ConsultarNfseServicoPrestadoEnvio>';

            $resposta = $this->chamarWs('ConsultarNfseServicoPrestado', ['xml' => $xml]);
            return ['ok' => true, 'xml_retorno' => (string) $resposta, 'mensagem' => null];
        } catch (\Throwable $e) {
            return ['ok' => false, 'mensagem' => $e->getMessage(), 'xml_retorno' => null];
        }
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Privados
    // ─────────────────────────────────────────────────────────────────────────

    private function chamarWs(string $metodo, array $params)
    {
        $homologacao = $this->est->ambiente_nfse === 'HOMOLOGACAO';
        $baseUrl = $homologacao
            ? 'https://nfehml.prefeitura.sp.gov.br/ws/lotenfsev2.asmx'
            : 'https://nfe.prefeitura.sp.gov.br/ws/lotenfsev2.asmx';

        $opts = [
            'trace'        => true,
            'exceptions'   => true,
            'cache_wsdl'   => WSDL_CACHE_BOTH,
            'stream_context'=> stream_context_create([
                'ssl' => [
                    'verify_peer'      => false,
                    'verify_peer_name' => false,
                    'allow_self_signed'=> true,
                ],
            ]),
        ];

        // Autenticação por certificado (mutual TLS)
        if (!empty($this->cert['pkcs12_path'])) {
            $opts['local_cert'] = $this->cert['pkcs12_path'];
            if (!empty($this->cert['senha'])) {
                $opts['passphrase'] = $this->cert['senha'];
            }
        }

        $client   = new SoapClient($baseUrl . '?WSDL', $opts);
        $resposta = $client->$metodo($params);

        return $resposta;
    }

    private function parsarRespostaEnvio($resposta): array
    {
        $xmlStr = is_object($resposta)
            ? (isset($resposta->EnviarLoteRpsSincronoResult) ? $resposta->EnviarLoteRpsSincronoResult : (string)$resposta)
            : (string)$resposta;

        $doc = new \DOMDocument();
        if (!@$doc->loadXML($xmlStr)) {
            return ['ok' => false, 'mensagem' => 'Resposta inválida da prefeitura.', 'xml_retorno' => $xmlStr];
        }

        // Erro
        $erros = $doc->getElementsByTagName('Erro');
        if ($erros->length > 0) {
            $msgs = [];
            for ($i = 0; $i < $erros->length; $i++) {
                $el = $erros->item($i);
                $cod  = $el->getElementsByTagName('Codigo')->item(0);
                $desc = $el->getElementsByTagName('Descricao')->item(0);
                $msgs[] = ($cod ? $cod->nodeValue . ': ' : '') . ($desc ? $desc->nodeValue : '');
            }
            return ['ok' => false, 'mensagem' => implode(' | ', $msgs), 'xml_retorno' => $xmlStr];
        }

        // Sucesso
        $numNfse = $doc->getElementsByTagName('Numero');
        $codVer  = $doc->getElementsByTagName('CodigoVerificacao');
        $lote    = $doc->getElementsByTagName('NumeroLote');
        $proto   = $doc->getElementsByTagName('Protocolo');

        return [
            'ok'                  => true,
            'numero_nfse'         => $numNfse->length > 0 ? $numNfse->item(0)->nodeValue : null,
            'codigo_verificacao'  => $codVer->length > 0  ? $codVer->item(0)->nodeValue  : null,
            'numero_lote'         => $lote->length > 0    ? $lote->item(0)->nodeValue    : null,
            'protocolo'           => $proto->length > 0   ? $proto->item(0)->nodeValue   : null,
            'xml_retorno'         => $xmlStr,
            'mensagem'            => null,
        ];
    }

    private function parsarRespostaCancelamento($resposta): array
    {
        $xmlStr = is_object($resposta) ? (string)$resposta : (string)$resposta;
        $doc = new \DOMDocument();
        if (!@$doc->loadXML($xmlStr)) {
            return ['ok' => false, 'mensagem' => 'Resposta de cancelamento inválida.', 'xml_retorno' => $xmlStr];
        }
        $erros = $doc->getElementsByTagName('Erro');
        if ($erros->length > 0) {
            $desc = $erros->item(0)->getElementsByTagName('Descricao')->item(0);
            return ['ok' => false, 'mensagem' => $desc ? $desc->nodeValue : 'Erro desconhecido.', 'xml_retorno' => $xmlStr];
        }
        return ['ok' => true, 'xml_retorno' => $xmlStr, 'mensagem' => null];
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

        $senha = $this->est->senha_certificado
            ? Crypt::decryptString($this->est->senha_certificado)
            : '';

        $pfxContent = file_get_contents($pfxPath);
        $certs      = [];

        if (!openssl_pkcs12_read($pfxContent, $certs, $senha)) {
            Log::warning('NFS-e: não foi possível ler o certificado de ' . $pfxPath);
            return [];
        }

        return array_merge($certs, [
            'pkcs12_path' => $pfxPath,
            'senha'       => $senha,
        ]);
    }
}
