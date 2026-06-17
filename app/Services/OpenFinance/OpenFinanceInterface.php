<?php

namespace App\Services\OpenFinance;

use App\Models\OpenFinanceConexao;

interface OpenFinanceInterface
{
    /**
     * Cria o consentimento e retorna a URL de autorização do banco.
     * Em sandbox, retorna null (sem redirect externo).
     */
    public function criarConsentimento(OpenFinanceConexao $conexao): ?string;

    /**
     * Troca o authorization code pelo access token.
     * Retorna os tokens ou lança \RuntimeException em caso de erro.
     */
    public function trocarCodigo(OpenFinanceConexao $conexao, string $code): array;

    /**
     * Sincroniza contas e transações dos últimos N dias.
     * Persiste em openfinance_contas e openfinance_transacoes.
     * Retorna ['contas' => int, 'transacoes' => int].
     */
    public function sincronizar(OpenFinanceConexao $conexao, int $dias = 90): array;

    /**
     * Revoga o consentimento no banco.
     */
    public function revogar(OpenFinanceConexao $conexao): bool;
}
