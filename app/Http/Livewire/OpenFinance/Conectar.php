<?php

namespace App\Http\Livewire\OpenFinance;

use App\Models\Estabelecimento;
use App\Models\OpenFinanceConexao;
use App\Services\OpenFinance\OpenFinanceServiceFactory;
use Livewire\Component;

class Conectar extends Component
{
    public bool $aberto = false;
    public string $codigoBanco = '';
    public string $ambiente = 'SANDBOX';
    public ?int $estabelecimento_id = null;

    public function abrir(): void  { $this->aberto = true; }
    public function fechar(): void { $this->aberto = false; $this->reset(['codigoBanco', 'ambiente']); }

    public function conectar(): void
    {
        $this->validate([
            'codigoBanco'       => 'required|in:' . implode(',', array_keys(OpenFinanceConexao::$bancos)),
            'ambiente'          => 'required|in:SANDBOX,PRODUCAO',
            'estabelecimento_id'=> 'nullable|exists:estabelecimentos,id',
        ]);

        $banco = OpenFinanceConexao::$bancos[$this->codigoBanco];

        $conexao = OpenFinanceConexao::create([
            'team_id'            => auth()->user()->currentTeam->id,
            'estabelecimento_id' => $this->estabelecimento_id ?: null,
            'codigo_banco'       => $this->codigoBanco,
            'nome_banco'         => $banco['nome'],
            'ambiente'           => $this->ambiente,
            'status'             => 'PENDENTE',
        ]);

        try {
            $service     = OpenFinanceServiceFactory::make($conexao);
            $redirectUrl = $service->criarConsentimento($conexao);

            $this->fechar();
            $this->emit('conexaoAdicionada');

            if ($redirectUrl) {
                // Produção: redireciona para o banco
                $this->redirect($redirectUrl);
                return;
            }

            // Sandbox: já autorizado, sincroniza imediatamente
            $resultado = $service->sincronizar($conexao);
            session()->flash('sucesso', "{$banco['nome']} conectado! {$resultado['contas']} conta(s) e {$resultado['transacoes']} transação(ões) importadas.");
        } catch (\Throwable $e) {
            $conexao->update(['status' => 'ERRO', 'error_message' => $e->getMessage()]);
            $this->addError('codigoBanco', 'Erro ao conectar: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $estabelecimentos = Estabelecimento::doTime()->ativos()->orderBy('razao_social')->get(['id','razao_social','nome_fantasia']);
        return view('livewire.open-finance.conectar', compact('estabelecimentos'));
    }
}
