<?php

namespace App\Services\OpenFinance;

use App\Models\OpenFinanceConexao;
use App\Models\OpenFinanceConta;
use App\Models\OpenFinanceTransacao;
use Carbon\Carbon;
use Illuminate\Support\Facades\Crypt;

/**
 * Simula o Open Finance Brasil com dados realistas para desenvolvimento/testes.
 * Não requer certificado digital nem acesso externo.
 */
class OpenFinanceSandboxService implements OpenFinanceInterface
{
    public function criarConsentimento(OpenFinanceConexao $conexao): ?string
    {
        // Sandbox: autoriza imediatamente sem redirect OAuth
        $conexao->update([
            'consent_id'   => 'sandbox-consent-' . $conexao->id . '-' . time(),
            'access_token' => 'sandbox-token-' . Crypt::encryptString('sandbox-bearer-' . $conexao->id),
            'status'       => 'AUTORIZADA',
            'token_expires_at' => now()->addYear(),
        ]);
        return null;
    }

    public function trocarCodigo(OpenFinanceConexao $conexao, string $code): array
    {
        // Sandbox não usa OAuth real
        return ['access_token' => 'sandbox', 'expires_in' => 3600];
    }

    public function sincronizar(OpenFinanceConexao $conexao, int $dias = 90): array
    {
        $teamId     = $conexao->team_id;
        $contasCriadas = 0;
        $txCriadas  = 0;

        // ── Contas mock ─────────────────────────────────────────────────────
        $contasMock = [
            [
                'account_id'     => 'sb-cc-' . $conexao->id,
                'tipo'           => 'CONTA_DEPOSITO_A_VISTA',
                'subtipo'        => 'INDIVIDUAL',
                'nome_titular'   => 'EMPRESA DEMONSTRACAO LTDA',
                'cpf_cnpj_titular'=> '12.345.678/0001-90',
                'numero_agencia' => '0001',
                'numero_conta'   => '12345',
                'digito_conta'   => '6',
                'saldo_disponivel'=> 18750.00,
                'saldo_bloqueado' => 500.00,
                'saldo_total'    => 19250.00,
            ],
            [
                'account_id'     => 'sb-poup-' . $conexao->id,
                'tipo'           => 'CONTA_POUPANCA',
                'subtipo'        => 'INDIVIDUAL',
                'nome_titular'   => 'EMPRESA DEMONSTRACAO LTDA',
                'cpf_cnpj_titular'=> '12.345.678/0001-90',
                'numero_agencia' => '0001',
                'numero_conta'   => '78901',
                'digito_conta'   => '2',
                'saldo_disponivel'=> 5320.50,
                'saldo_bloqueado' => 0.00,
                'saldo_total'    => 5320.50,
            ],
        ];

        $contasMap = [];
        foreach ($contasMock as $c) {
            $conta = OpenFinanceConta::updateOrCreate(
                ['conexao_id' => $conexao->id, 'account_id' => $c['account_id']],
                array_merge($c, [
                    'team_id'   => $teamId,
                    'data_saldo'=> now(),
                    'moeda'     => 'BRL',
                    'ativo'     => true,
                ])
            );
            if ($conta->wasRecentlyCreated) $contasCriadas++;
            $contasMap[$c['account_id']] = $conta->id;
        }

        // ── Transações mock (conta corrente) ────────────────────────────────
        $contaCorrenteId = $contasMap['sb-cc-' . $conexao->id];
        $transacoesMock  = $this->gerarTransacoesMock($conexao->id, $dias);

        foreach ($transacoesMock as $tx) {
            $criou = OpenFinanceTransacao::updateOrCreate(
                ['conta_id' => $contaCorrenteId, 'transaction_id' => $tx['transaction_id']],
                array_merge($tx, ['team_id' => $teamId, 'conta_id' => $contaCorrenteId])
            );
            if ($criou->wasRecentlyCreated) $txCriadas++;
        }

        $conexao->update(['ultima_sincronizacao' => now()]);

        return ['contas' => $contasCriadas, 'transacoes' => $txCriadas];
    }

    public function revogar(OpenFinanceConexao $conexao): bool
    {
        $conexao->update(['status' => 'REVOGADA', 'access_token' => null, 'refresh_token' => null]);
        return true;
    }

    // ─────────────────────────────────────────────────────────────────────────

    private function gerarTransacoesMock(int $conexaoId, int $dias): array
    {
        $base = [
            // Créditos
            ['tipo' => 'CREDITO', 'valor' => 12500.00, 'descricao' => 'SALARIO REF MES',          'contraparte' => 'FOLHA PAGAMENTO',     'op' => 'TED'],
            ['tipo' => 'CREDITO', 'valor' => 3200.00,  'descricao' => 'PIX RECEBIDO CLIENTE',      'contraparte' => 'ACME COMERCIO LTDA',  'op' => 'PIX'],
            ['tipo' => 'CREDITO', 'valor' => 1800.00,  'descricao' => 'PIX RECEBIDO SERVICOS',     'contraparte' => 'JOAO SILVA',          'op' => 'PIX'],
            ['tipo' => 'CREDITO', 'valor' => 540.00,   'descricao' => 'JUROS APLICACAO',           'contraparte' => 'BANCO SANDBOX',       'op' => 'OUTROS'],
            ['tipo' => 'CREDITO', 'valor' => 220.00,   'descricao' => 'ESTORNO COBRANCA INDEVIDA', 'contraparte' => 'BANCO SANDBOX',       'op' => 'OUTROS'],
            // Débitos
            ['tipo' => 'DEBITO', 'valor' => 2800.00,   'descricao' => 'ALUGUEL SALA COMERCIAL',    'contraparte' => 'IMOBILIARIA ABC',     'op' => 'TED'],
            ['tipo' => 'DEBITO', 'valor' => 1240.00,   'descricao' => 'PAGTO FORNECEDOR',          'contraparte' => 'MATERIAIS EXPRESS',   'op' => 'PIX'],
            ['tipo' => 'DEBITO', 'valor' => 890.50,    'descricao' => 'ENERGIA ELETRICA',          'contraparte' => 'COPEL',               'op' => 'BOLETO'],
            ['tipo' => 'DEBITO', 'valor' => 320.00,    'descricao' => 'TELEFONE / INTERNET',       'contraparte' => 'VIVO EMPRESAS',       'op' => 'BOLETO'],
            ['tipo' => 'DEBITO', 'valor' => 180.00,    'descricao' => 'SISTEMA CONTABILIDADE',     'contraparte' => 'SOFTCONTAB LTDA',     'op' => 'PIX'],
            ['tipo' => 'DEBITO', 'valor' => 750.00,    'descricao' => 'SEGURO EMPRESARIAL',        'contraparte' => 'PORTO SEGURO',        'op' => 'BOLETO'],
            ['tipo' => 'DEBITO', 'valor' => 410.00,    'descricao' => 'MANUTENCAO EQUIPAMENTOS',   'contraparte' => 'TECH SERVICE',        'op' => 'PIX'],
            ['tipo' => 'DEBITO', 'valor' => 88.90,     'descricao' => 'TARIFA MANUTENCAO CONTA',   'contraparte' => null,                  'op' => 'TARIFA'],
            ['tipo' => 'DEBITO', 'valor' => 35.00,     'descricao' => 'TARIFA PACOTE SERVICOS',    'contraparte' => null,                  'op' => 'TARIFA'],
            ['tipo' => 'DEBITO', 'valor' => 265.00,    'descricao' => 'MATERIAL ESCRITORIO',       'contraparte' => 'PAPELARIA CENTRAL',   'op' => 'PIX'],
            ['tipo' => 'DEBITO', 'valor' => 1900.00,   'descricao' => 'CONTABIL / ASSESSORIA',     'contraparte' => 'ESCRITORIO CONTABIL', 'op' => 'TED'],
            ['tipo' => 'DEBITO', 'valor' => 620.00,    'descricao' => 'PUBLICIDADE DIGITAL',       'contraparte' => 'AGENCIA DIGITAL',     'op' => 'PIX'],
            ['tipo' => 'DEBITO', 'valor' => 145.00,    'descricao' => 'ASSINATURA SOFTWARE',       'contraparte' => 'SAAS TOOLS',          'op' => 'BOLETO'],
            ['tipo' => 'DEBITO', 'valor' => 385.00,    'descricao' => 'COMBUSTIVEL VEICULO',       'contraparte' => 'POSTO GASOLINA',      'op' => 'PIX'],
            ['tipo' => 'DEBITO', 'valor' => 230.00,    'descricao' => 'VALE ALIMENTACAO',          'contraparte' => 'TICKET RESTAURANTE',  'op' => 'BOLETO'],
        ];

        $hoje   = Carbon::today();
        $txList = [];
        $step   = (int) max(1, floor($dias / count($base)));

        foreach ($base as $i => $tx) {
            $offset = $i * $step;
            if ($offset >= $dias) break;
            $data = $hoje->copy()->subDays($offset);

            $txList[] = [
                'transaction_id'   => 'sb-tx-' . $conexaoId . '-' . ($i + 1),
                'tipo'             => $tx['tipo'],
                'valor'            => $tx['valor'],
                'descricao'        => $tx['descricao'],
                'nome_contraparte' => $tx['contraparte'],
                'tipo_operacao'    => $tx['op'],
                'data_transacao'   => $data->format('Y-m-d'),
                'data_lancamento'  => $data->format('Y-m-d'),
                'status_transacao' => 'DISPONIVEL',
                'importada'        => false,
            ];
        }

        return $txList;
    }
}
