<?php

namespace App\Services\NfSe;

use App\Models\Estabelecimento;
use App\Models\NfSe;
use DOMDocument;
use DOMXPath;

/**
 * Gera o XML ABRASF 2.03 para envio de RPS.
 * Também realiza a assinatura digital XMLDSig quando o certificado está disponível.
 */
class XmlBuilderAbrasf
{
    const NS = 'http://www.abrasf.org.br/nfse.xsd';

    /**
     * Monta o XML do lote com um único RPS e assina se houver certificado.
     */
    public function buildLoteRps(NfSe $nfse, Estabelecimento $est, array $cert = []): string
    {
        $rpsXml = $this->buildRps($nfse, $est);

        // Assina o RPS se o certificado foi fornecido
        if (!empty($cert)) {
            $rpsXml = $this->assinarXml($rpsXml, 'InfRps', $cert);
        }

        $cnpjLimpo = preg_replace('/\D/', '', $est->cnpj);
        $im        = preg_replace('/\D/', '', $est->im ?? '');

        $xml  = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<EnviarLoteRpsSincronoEnvio xmlns="' . self::NS . '">';
        $xml .= '<LoteRps versao="2.03">';
        $xml .=   '<NumeroLote>' . $nfse->numero_rps . '</NumeroLote>';
        $xml .=   '<CpfCnpj><Cnpj>' . $cnpjLimpo . '</Cnpj></CpfCnpj>';
        $xml .=   '<InscricaoMunicipal>' . $im . '</InscricaoMunicipal>';
        $xml .=   '<QuantidadeRps>1</QuantidadeRps>';
        $xml .=   '<ListaRps>';
        $xml .=     $rpsXml;
        $xml .=   '</ListaRps>';
        $xml .= '</LoteRps>';
        $xml .= '</EnviarLoteRpsSincronoEnvio>';

        return $xml;
    }

    /**
     * Monta o XML de cancelamento.
     */
    public function buildCancelamento(NfSe $nfse, Estabelecimento $est, string $motivo, array $cert = []): string
    {
        $cnpjLimpo = preg_replace('/\D/', '', $est->cnpj);
        $im        = preg_replace('/\D/', '', $est->im ?? '');
        $ibge      = preg_replace('/\D/', '', $est->municipio_ibge ?? '3550308');

        $xml  = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<CancelarNfseEnvio xmlns="' . self::NS . '">';
        $xml .= '<Pedido>';
        $xml .= '<InfPedidoCancelamento Id="canc' . $nfse->id . '">';
        $xml .=   '<IdentificacaoNfse>';
        $xml .=     '<Numero>' . $nfse->numero_nfse . '</Numero>';
        $xml .=     '<CpfCnpj><Cnpj>' . $cnpjLimpo . '</Cnpj></CpfCnpj>';
        $xml .=     '<InscricaoMunicipal>' . $im . '</InscricaoMunicipal>';
        $xml .=     '<CodigoMunicipio>' . $ibge . '</CodigoMunicipio>';
        $xml .=   '</IdentificacaoNfse>';
        $xml .=   '<CodigoCancelamento>2</CodigoCancelamento>';
        $xml .= '</InfPedidoCancelamento>';
        $xml .= '</Pedido>';
        $xml .= '</CancelarNfseEnvio>';

        if (!empty($cert)) {
            $xml = $this->assinarXml($xml, 'InfPedidoCancelamento', $cert);
        }

        return $xml;
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Privados
    // ─────────────────────────────────────────────────────────────────────────

    private function buildRps(NfSe $nfse, Estabelecimento $est): string
    {
        $cnpjLimpo = preg_replace('/\D/', '', $est->cnpj);
        $im        = preg_replace('/\D/', '', $est->im ?? '');
        $ibge      = $nfse->codigo_municipio_prestacao ?: preg_replace('/\D/', '', $est->municipio_ibge ?? '3550308');

        $dataEmissao = $nfse->data_emissao->format('Y-m-d') . 'T00:00:00';

        // Tomador
        $tomadorXml = $this->buildTomador($nfse);

        // Alíquota no formato decimal (0.0300 → "0.0300")
        $aliquota = number_format((float)$nfse->aliquota_iss, 4, '.', '');

        $xml  = '<Rps>';
        $xml .= '<InfRps Id="rps' . $nfse->numero_rps . '">';
        $xml .=   '<IdentificacaoRps>';
        $xml .=     '<Numero>' . $nfse->numero_rps . '</Numero>';
        $xml .=     '<Serie>' . htmlspecialchars($nfse->serie_rps) . '</Serie>';
        $xml .=     '<Tipo>' . $nfse->tipo_rps . '</Tipo>';
        $xml .=   '</IdentificacaoRps>';
        $xml .=   '<DataEmissao>' . $dataEmissao . '</DataEmissao>';
        $xml .=   '<NaturezaOperacao>' . $nfse->natureza_operacao . '</NaturezaOperacao>';
        $xml .=   '<OptanteSimplesNacional>' . ($nfse->optante_simples_nacional ? 1 : 2) . '</OptanteSimplesNacional>';
        $xml .=   '<IncentivadorCultural>' . ($nfse->incentivador_cultural ? 1 : 2) . '</IncentivadorCultural>';
        $xml .=   '<Status>1</Status>';
        $xml .=   '<Servico>';
        $xml .=     '<Valores>';
        $xml .=       '<ValorServicos>' . $this->fmt($nfse->valor_servico) . '</ValorServicos>';
        $xml .=       '<ValorDeducoes>' . $this->fmt($nfse->valor_deducoes) . '</ValorDeducoes>';
        $xml .=       '<ValorPis>' . $this->fmt($nfse->valor_pis) . '</ValorPis>';
        $xml .=       '<ValorCofins>' . $this->fmt($nfse->valor_cofins) . '</ValorCofins>';
        $xml .=       '<ValorInss>' . $this->fmt($nfse->valor_inss) . '</ValorInss>';
        $xml .=       '<ValorIr>' . $this->fmt($nfse->valor_ir) . '</ValorIr>';
        $xml .=       '<ValorCsll>' . $this->fmt($nfse->valor_csll) . '</ValorCsll>';
        $xml .=       '<IssRetido>' . ($nfse->iss_retido ? 1 : 2) . '</IssRetido>';
        $xml .=       '<ValorIss>' . $this->fmt($nfse->valor_iss) . '</ValorIss>';
        if ($nfse->iss_retido) {
            $xml .= '<ValorIssRetido>' . $this->fmt($nfse->valor_iss) . '</ValorIssRetido>';
        }
        $xml .=       '<OutrasRetencoes>' . $this->fmt($nfse->outras_retencoes) . '</OutrasRetencoes>';
        $xml .=       '<BaseCalculo>' . $this->fmt(max(0, (float)$nfse->valor_servico - (float)$nfse->valor_deducoes)) . '</BaseCalculo>';
        $xml .=       '<Aliquota>' . $aliquota . '</Aliquota>';
        $xml .=       '<ValorLiquidoNfse>' . $this->fmt($nfse->valor_liquido) . '</ValorLiquidoNfse>';
        $xml .=       '<DescontoIncondicionado>' . $this->fmt($nfse->desconto_incondicionado) . '</DescontoIncondicionado>';
        $xml .=       '<DescontoCondicionado>' . $this->fmt($nfse->desconto_condicionado) . '</DescontoCondicionado>';
        $xml .=     '</Valores>';
        $xml .=     '<ItemListaServico>' . htmlspecialchars($nfse->item_lista_servico) . '</ItemListaServico>';
        if ($nfse->codigo_cnae) {
            $xml .= '<CodigoCnae>' . htmlspecialchars($nfse->codigo_cnae) . '</CodigoCnae>';
        }
        if ($nfse->codigo_tributacao_municipio) {
            $xml .= '<CodigoTributacaoMunicipio>' . htmlspecialchars($nfse->codigo_tributacao_municipio) . '</CodigoTributacaoMunicipio>';
        }
        $xml .=     '<Discriminacao>' . htmlspecialchars($nfse->discriminacao) . '</Discriminacao>';
        $xml .=     '<CodigoMunicipio>' . $ibge . '</CodigoMunicipio>';
        $xml .=     '<CodigoPais>1058</CodigoPais>';
        $xml .=     '<ExigibilidadeISS>' . $nfse->exigibilidade_iss . '</ExigibilidadeISS>';
        if ($nfse->exigibilidade_iss == 1) {
            $xml .= '<MunicipioIncidencia>' . $ibge . '</MunicipioIncidencia>';
        }
        $xml .=   '</Servico>';
        $xml .=   '<Prestador>';
        $xml .=     '<CpfCnpj><Cnpj>' . $cnpjLimpo . '</Cnpj></CpfCnpj>';
        $xml .=     '<InscricaoMunicipal>' . $im . '</InscricaoMunicipal>';
        $xml .=   '</Prestador>';
        $xml .=   $tomadorXml;
        $xml .= '</InfRps>';
        $xml .= '</Rps>';

        return $xml;
    }

    private function buildTomador(NfSe $nfse): string
    {
        if (!$nfse->tomador_cpf_cnpj) {
            return '';
        }

        $docLimpo = preg_replace('/\D/', '', $nfse->tomador_cpf_cnpj);
        $docXml   = strlen($docLimpo) === 14
            ? '<Cnpj>' . $docLimpo . '</Cnpj>'
            : '<Cpf>' . $docLimpo . '</Cpf>';

        $xml  = '<Tomador>';
        $xml .= '<IdentificacaoTomador>';
        $xml .=   '<CpfCnpj>' . $docXml . '</CpfCnpj>';
        if ($nfse->tomador_im) {
            $xml .= '<InscricaoMunicipal>' . htmlspecialchars($nfse->tomador_im) . '</InscricaoMunicipal>';
        }
        $xml .= '</IdentificacaoTomador>';
        if ($nfse->tomador_razao_social) {
            $xml .= '<RazaoSocial>' . htmlspecialchars($nfse->tomador_razao_social) . '</RazaoSocial>';
        }
        // Endereço (obrigatório se tomador tem CNPJ segundo algumas prefeituras)
        if ($nfse->tomador_logradouro) {
            $cep  = preg_replace('/\D/', '', $nfse->tomador_cep ?? '');
            $ibge = preg_replace('/\D/', '', $nfse->tomador_codigo_municipio ?? '');
            $xml .= '<Endereco>';
            $xml .=   '<Endereco>' . htmlspecialchars($nfse->tomador_logradouro) . '</Endereco>';
            $xml .=   '<Numero>' . htmlspecialchars($nfse->tomador_numero ?? 'S/N') . '</Numero>';
            if ($nfse->tomador_complemento) {
                $xml .= '<Complemento>' . htmlspecialchars($nfse->tomador_complemento) . '</Complemento>';
            }
            $xml .=   '<Bairro>' . htmlspecialchars($nfse->tomador_bairro ?? '') . '</Bairro>';
            if ($ibge) {
                $xml .= '<CodigoMunicipio>' . $ibge . '</CodigoMunicipio>';
            }
            $xml .=   '<Uf>' . htmlspecialchars($nfse->tomador_uf ?? 'SP') . '</Uf>';
            $xml .=   '<CodigoPais>1058</CodigoPais>';
            if ($cep) {
                $xml .= '<Cep>' . $cep . '</Cep>';
            }
            $xml .= '</Endereco>';
        }
        if ($nfse->tomador_email || $nfse->tomador_telefone) {
            $xml .= '<Contato>';
            if ($nfse->tomador_telefone) {
                $fone = preg_replace('/\D/', '', $nfse->tomador_telefone);
                $xml .= '<Telefone>' . $fone . '</Telefone>';
            }
            if ($nfse->tomador_email) {
                $xml .= '<Email>' . htmlspecialchars($nfse->tomador_email) . '</Email>';
            }
            $xml .= '</Contato>';
        }
        $xml .= '</Tomador>';

        return $xml;
    }

    /**
     * Assina digitalmente o elemento com Id usando RSA-SHA1 (XMLDSig).
     * Requer: $cert['pkey'] (private key PEM), $cert['cert'] (certificate PEM).
     */
    public function assinarXml(string $xml, string $tagParaAssinar, array $cert): string
    {
        if (empty($cert['pkey']) || empty($cert['cert'])) {
            return $xml;
        }

        $doc = new DOMDocument('1.0', 'UTF-8');
        $doc->loadXML($xml);
        $doc->preserveWhiteSpace = false;

        // Localiza o elemento a assinar
        $nodes = $doc->getElementsByTagName($tagParaAssinar);
        if ($nodes->length === 0) {
            return $xml;
        }
        $node = $nodes->item(0);
        $id   = $node->getAttribute('Id');

        // C14N do elemento
        $c14n = $node->C14N(false, false, null, null);

        // Digest SHA1
        $digestValue = base64_encode(hash('sha1', $c14n, true));

        // SignedInfo
        $signedInfoXml  = '<SignedInfo xmlns="http://www.w3.org/2000/09/xmldsig#">';
        $signedInfoXml .= '<CanonicalizationMethod Algorithm="http://www.w3.org/TR/2001/REC-xml-c14n-20010315"/>';
        $signedInfoXml .= '<SignatureMethod Algorithm="http://www.w3.org/2000/09/xmldsig#rsa-sha1"/>';
        $signedInfoXml .= '<Reference URI="#' . $id . '">';
        $signedInfoXml .= '<Transforms>';
        $signedInfoXml .= '<Transform Algorithm="http://www.w3.org/2000/09/xmldsig#enveloped-signature"/>';
        $signedInfoXml .= '<Transform Algorithm="http://www.w3.org/TR/2001/REC-xml-c14n-20010315"/>';
        $signedInfoXml .= '</Transforms>';
        $signedInfoXml .= '<DigestMethod Algorithm="http://www.w3.org/2000/09/xmldsig#sha1"/>';
        $signedInfoXml .= '<DigestValue>' . $digestValue . '</DigestValue>';
        $signedInfoXml .= '</Reference>';
        $signedInfoXml .= '</SignedInfo>';

        // C14N do SignedInfo
        $docSI = new DOMDocument();
        $docSI->loadXML($signedInfoXml);
        $c14nSI = $docSI->documentElement->C14N(false, false, null, null);

        // Assina com RSA-SHA1
        $privateKey = openssl_pkey_get_private($cert['pkey']);
        openssl_sign($c14nSI, $rawSignature, $privateKey, OPENSSL_ALGO_SHA1);
        $signatureValue = base64_encode($rawSignature);

        // Certificado em base64 (sem headers)
        $certPem = $cert['cert'];
        $certB64 = str_replace(
            ['-----BEGIN CERTIFICATE-----', '-----END CERTIFICATE-----', "\n", "\r", ' '],
            '',
            $certPem
        );

        // Monta elemento Signature
        $signatureXml  = '<Signature xmlns="http://www.w3.org/2000/09/xmldsig#">';
        $signatureXml .= $signedInfoXml;
        $signatureXml .= '<SignatureValue>' . $signatureValue . '</SignatureValue>';
        $signatureXml .= '<KeyInfo>';
        $signatureXml .= '<X509Data><X509Certificate>' . $certB64 . '</X509Certificate></X509Data>';
        $signatureXml .= '</KeyInfo>';
        $signatureXml .= '</Signature>';

        // Insere Signature como filho do pai do elemento assinado (ex: dentro de <Rps> ou <Pedido>)
        $sigFrag = $doc->createDocumentFragment();
        $sigFrag->appendXML($signatureXml);
        $node->parentNode->appendChild($sigFrag);

        return $doc->saveXML();
    }

    private function fmt($value): string
    {
        return number_format((float)$value, 2, '.', '');
    }
}
