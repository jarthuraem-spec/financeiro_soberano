<?php

namespace App\Services\NfSe;

use App\Models\Estabelecimento;

class NfSeServiceFactory
{
    public static function make(Estabelecimento $est): NfSeServiceInterface
    {
        switch ($est->prefeitura) {
            case 'SAO_PAULO':
                return new SaoPauloNfSeService($est);
            case 'GUARULHOS':
                return new GuarulhosNfSeService($est);
            default:
                // Prefeitura genérica — usa a implementação de SP como base ABRASF
                return new SaoPauloNfSeService($est);
        }
    }
}
