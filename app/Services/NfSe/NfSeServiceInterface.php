<?php

namespace App\Services\NfSe;

use App\Models\NfSe;

interface NfSeServiceInterface
{
    /**
     * Envia o RPS para a prefeitura e retorna o resultado.
     * Sucesso: ['ok' => true, 'numero_nfse' => '...', 'codigo_verificacao' => '...', 'xml_retorno' => '...']
     * Erro:    ['ok' => false, 'mensagem' => '...', 'xml_retorno' => '...']
     */
    public function enviar(NfSe $nfse): array;

    /**
     * Cancela a NFS-e na prefeitura.
     */
    public function cancelar(NfSe $nfse, string $motivo): array;

    /**
     * Consulta a situação da NFS-e na prefeitura.
     */
    public function consultar(NfSe $nfse): array;
}
