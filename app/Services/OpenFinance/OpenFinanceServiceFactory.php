<?php

namespace App\Services\OpenFinance;

use App\Models\OpenFinanceConexao;

class OpenFinanceServiceFactory
{
    public static function make(OpenFinanceConexao $conexao): OpenFinanceInterface
    {
        if ($conexao->ambiente === 'SANDBOX') {
            return new OpenFinanceSandboxService();
        }
        return new OpenFinanceBcbService($conexao);
    }
}
