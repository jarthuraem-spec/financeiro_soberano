<?php

namespace App\Http\Controllers;

use App\Models\OpenFinanceConexao;
use App\Services\OpenFinance\OpenFinanceServiceFactory;

class OpenFinanceController extends Controller
{
    public function index()
    {
        return view('open-finance.index');
    }

    /**
     * Callback OAuth recebido do banco após autorização do usuário.
     * GET /openfinance/callback?code=...&state=...
     */
    public function callback()
    {
        $code  = request('code');
        $state = request('state');
        $error = request('error');

        if ($error) {
            session()->flash('erro', 'Autorização negada pelo banco: ' . request('error_description', $error));
            return redirect()->route('openfinance.index');
        }

        // Recupera conexão do state
        $stateData = json_decode(base64_decode($state), true);
        $conexaoId = $stateData['conexao_id'] ?? null;

        if (!$conexaoId) {
            session()->flash('erro', 'State inválido no callback.');
            return redirect()->route('openfinance.index');
        }

        $conexao = OpenFinanceConexao::where('team_id', auth()->user()->currentTeam->id)
            ->findOrFail($conexaoId);

        try {
            $service = OpenFinanceServiceFactory::make($conexao);
            $service->trocarCodigo($conexao, $code);

            // Sincroniza imediatamente após autorização
            $resultado = $service->sincronizar($conexao);

            session()->flash('sucesso', "{$conexao->nome_banco} autorizado! {$resultado['contas']} conta(s) e {$resultado['transacoes']} transação(ões) importadas.");
        } catch (\Throwable $e) {
            $conexao->update(['status' => 'ERRO', 'error_message' => $e->getMessage()]);
            session()->flash('erro', 'Erro ao finalizar autorização: ' . $e->getMessage());
        }

        return redirect()->route('openfinance.index');
    }
}
