<?php

namespace App\Services\OpenFinance;

use App\Models\OpenFinanceConexao;
use App\Models\OpenFinanceConta;
use App\Models\OpenFinanceTransacao;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Integração real com Open Finance Brasil (BCB).
 *
 * PRÉ-REQUISITOS PARA PRODUÇÃO:
 * 1. Registro no Diretório Open Finance Brasil (https://web.directory.openbankingbrasil.org.br)
 * 2. Certificado de transporte ICP-Brasil (eIDAS) para mTLS
 * 3. Certificado de assinatura (também ICP-Brasil) para request objects (JAR)
 * 4. DCR (Dynamic Client Registration) em cada instituição participante
 * 5. client_id e endpoints JWKS cadastrados
 *
 * FLUXO OAUTH FAPI 1.0 Advanced:
 * 1. POST /consents/v3/consents → obtém consentId
 * 2. Redireciona usuário para /auth?request={signed-jwt}&...
 * 3. Callback recebe code + state
 * 4. POST /token → access_token + refresh_token
 * 5. GET /accounts/v2/accounts com Bearer token + mTLS
 */
class OpenFinanceBcbService implements OpenFinanceInterface
{
    // Endpoints de cada instituição (obter via BCB Directory API em produção)
    // https://data.directory.openbankingbrasil.org.br/participants
    private static array $endpoints = [
        '341' => [
            'authorization_endpoint' => 'https://sts.itau.com.br/as/authorization.oauth2',
            'token_endpoint'         => 'https://sts.itau.com.br/as/token.oauth2',
            'consent_endpoint'       => 'https://secure.api.itau.com.br/consents/v3',
            'accounts_endpoint'      => 'https://secure.api.itau.com.br/open-banking/accounts/v2',
        ],
        '237' => [
            'authorization_endpoint' => 'https://login.bradesco.com.br/as/authorization.oauth2',
            'token_endpoint'         => 'https://login.bradesco.com.br/as/token.oauth2',
            'consent_endpoint'       => 'https://proxy.api.prebanco.com.br/bradesco-open-banking-consents-server-proxy/consents/v3',
            'accounts_endpoint'      => 'https://proxy.api.prebanco.com.br/bradesco-open-banking-accounts-server-proxy/accounts/v2',
        ],
        '033' => [
            'authorization_endpoint' => 'https://trust.openbanking.santander.com.br/as/authorization.oauth2',
            'token_endpoint'         => 'https://trust.openbanking.santander.com.br/as/token.oauth2',
            'consent_endpoint'       => 'https://openbanking.santander.com.br/consents/v3',
            'accounts_endpoint'      => 'https://openbanking.santander.com.br/accounts/v2',
        ],
    ];

    private OpenFinanceConexao $conexao;
    private array $eps;
    private string $clientId;
    private string $redirectUri;
    private string $certPath;
    private string $certKeyPath;

    public function __construct(OpenFinanceConexao $conexao)
    {
        $this->conexao     = $conexao;
        $this->eps         = self::$endpoints[$conexao->codigo_banco] ?? [];
        $this->clientId    = config('openfinance.client_id', '');
        $this->redirectUri = config('openfinance.redirect_uri', url('/openfinance/callback'));
        $this->certPath    = config('openfinance.certificado_path', '');
        $this->certKeyPath = config('openfinance.certificado_key_path', '');
    }

    public function criarConsentimento(OpenFinanceConexao $conexao): ?string
    {
        if (empty($this->eps)) {
            throw new \RuntimeException("Endpoints não configurados para banco {$conexao->codigo_banco}");
        }

        // 1. Cria consentimento
        $resp = $this->httpClient()->post($this->eps['consent_endpoint'] . '/consents', [
            'data' => [
                'loggedUser' => [
                    'document' => ['identification' => preg_replace('/\D/', '', $conexao->estabelecimento->cnpj ?? ''), 'rel' => 'CNPJ'],
                ],
                'permissions' => [
                    'ACCOUNTS_READ', 'ACCOUNTS_BALANCES_READ', 'ACCOUNTS_TRANSACTIONS_READ',
                    'RESOURCES_READ',
                ],
                'expirationDateTime' => now()->addYear()->toIso8601String(),
            ],
        ]);

        if (!$resp->successful()) {
            throw new \RuntimeException('Erro ao criar consentimento: ' . $resp->body());
        }

        $consentId = $resp->json('data.consentId');

        $conexao->update([
            'consent_id' => $consentId,
            'status'     => 'PENDENTE',
        ]);

        // 2. Monta URL de autorização
        $state = base64_encode(json_encode(['conexao_id' => $conexao->id]));
        session(['openfinance_state' => $state]);

        $params = http_build_query([
            'response_type'  => 'code',
            'client_id'      => $this->clientId,
            'scope'          => 'openid accounts consent:' . $consentId,
            'redirect_uri'   => $this->redirectUri,
            'state'          => $state,
            'nonce'          => bin2hex(random_bytes(16)),
        ]);

        return $this->eps['authorization_endpoint'] . '?' . $params;
    }

    public function trocarCodigo(OpenFinanceConexao $conexao, string $code): array
    {
        $resp = $this->httpClient()->post($this->eps['token_endpoint'], [
            'grant_type'   => 'authorization_code',
            'code'         => $code,
            'redirect_uri' => $this->redirectUri,
            'client_id'    => $this->clientId,
        ]);

        if (!$resp->successful()) {
            throw new \RuntimeException('Erro ao trocar código: ' . $resp->body());
        }

        $tokens = $resp->json();

        $conexao->update([
            'access_token'    => $tokens['access_token'],
            'refresh_token'   => $tokens['refresh_token'] ?? null,
            'token_expires_at'=> now()->addSeconds($tokens['expires_in'] ?? 3600),
            'status'          => 'AUTORIZADA',
        ]);

        return $tokens;
    }

    public function sincronizar(OpenFinanceConexao $conexao, int $dias = 90): array
    {
        $token         = $conexao->access_token_decryptado;
        $teamId        = $conexao->team_id;
        $contasCriadas = 0;
        $txCriadas     = 0;

        // 1. Lista contas
        $respContas = $this->httpClient($token)->get($this->eps['accounts_endpoint'] . '/accounts');
        if (!$respContas->successful()) {
            throw new \RuntimeException('Erro ao listar contas: ' . $respContas->body());
        }

        foreach ($respContas->json('data', []) as $contaApi) {
            $accountId = $contaApi['accountId'] ?? $contaApi['compeCode'] . '-' . $contaApi['number'];

            // 2. Busca saldo
            $respSaldo = $this->httpClient($token)->get(
                $this->eps['accounts_endpoint'] . '/accounts/' . $accountId . '/balances'
            );
            $saldo = $respSaldo->successful() ? $respSaldo->json('data', []) : [];

            $conta = OpenFinanceConta::updateOrCreate(
                ['conexao_id' => $conexao->id, 'account_id' => $accountId],
                [
                    'team_id'          => $teamId,
                    'tipo'             => $contaApi['type'] ?? 'CONTA_DEPOSITO_A_VISTA',
                    'subtipo'          => $contaApi['subtype'] ?? null,
                    'numero_agencia'   => $contaApi['branchCode'] ?? null,
                    'numero_conta'     => $contaApi['number'] ?? null,
                    'digito_conta'     => $contaApi['checkDigit'] ?? null,
                    'saldo_disponivel' => $saldo['availableAmount'] ?? 0,
                    'saldo_bloqueado'  => $saldo['blockedAmount'] ?? 0,
                    'saldo_total'      => ($saldo['availableAmount'] ?? 0) + ($saldo['blockedAmount'] ?? 0),
                    'data_saldo'       => now(),
                    'moeda'            => 'BRL',
                    'ativo'            => true,
                ]
            );
            if ($conta->wasRecentlyCreated) $contasCriadas++;

            // 3. Busca transações
            $dataInicio = Carbon::today()->subDays($dias)->format('Y-m-d');
            $dataFim    = Carbon::today()->format('Y-m-d');

            $respTx = $this->httpClient($token)->get(
                $this->eps['accounts_endpoint'] . '/accounts/' . $accountId . '/transactions-current',
                ['fromBookingDate' => $dataInicio, 'toBookingDate' => $dataFim]
            );

            if ($respTx->successful()) {
                foreach ($respTx->json('data', []) as $txApi) {
                    $txId = $txApi['transactionId'] ?? ($txApi['completedAuthorisedPaymentType'] . '-' . $txApi['transactionDate'] . '-' . md5(json_encode($txApi)));

                    $criou = OpenFinanceTransacao::updateOrCreate(
                        ['conta_id' => $conta->id, 'transaction_id' => $txId],
                        [
                            'team_id'          => $teamId,
                            'tipo'             => $txApi['creditDebitType'] === 'CREDITO' ? 'CREDITO' : 'DEBITO',
                            'valor'            => abs($txApi['amount'] ?? 0),
                            'descricao'        => $txApi['transactionName'] ?? null,
                            'nome_contraparte' => $txApi['chargeIdentificator'] ?? null,
                            'tipo_operacao'    => $txApi['completedAuthorisedPaymentType'] ?? null,
                            'numero_documento' => $txApi['paymentIdentification'] ?? null,
                            'data_transacao'   => $txApi['transactionDate'] ?? null,
                            'data_lancamento'  => $txApi['transactionDate'] ?? null,
                            'status_transacao' => $txApi['status'] ?? 'DISPONIVEL',
                            'importada'        => false,
                        ]
                    );
                    if ($criou->wasRecentlyCreated) $txCriadas++;
                }
            }
        }

        $conexao->update(['ultima_sincronizacao' => now()]);

        return ['contas' => $contasCriadas, 'transacoes' => $txCriadas];
    }

    public function revogar(OpenFinanceConexao $conexao): bool
    {
        try {
            $token = $conexao->access_token_decryptado;
            if ($token && !empty($this->eps['consent_endpoint'])) {
                $this->httpClient($token)->delete(
                    $this->eps['consent_endpoint'] . '/consents/' . $conexao->consent_id
                );
            }
        } catch (\Throwable $e) {
            Log::warning('OpenFinance revogar: ' . $e->getMessage());
        }

        $conexao->update(['status' => 'REVOGADA', 'access_token' => null, 'refresh_token' => null]);
        return true;
    }

    // ─────────────────────────────────────────────────────────────────────────

    private function httpClient(?string $bearerToken = null)
    {
        $client = Http::acceptJson()->withOptions([
            'cert'    => $this->certPath    ?: null,
            'ssl_key' => $this->certKeyPath ?: null,
        ]);

        if ($bearerToken) {
            $client = $client->withToken($bearerToken);
        } else {
            $client = $client->withHeaders(['client_id' => $this->clientId]);
        }

        return $client;
    }
}
