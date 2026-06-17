<?php

namespace App\Http\Livewire\OpenFinance;

use App\Models\OpenFinanceConexao;
use App\Models\OpenFinanceConta;
use App\Models\OpenFinanceTransacao;
use App\Models\Titulo;
use App\Services\OpenFinance\OpenFinanceServiceFactory;
use Livewire\Component;

class Index extends Component
{
    public ?int $conexaoAberta = null;
    public bool $sincronizando = false;
    public ?int $confirmandoRevogacao = null;
    public ?int $importandoTx = null;

    // Filtro de transações
    public string $filtroTipo = '';
    public string $filtroDataInicio = '';
    public string $filtroDataFim = '';

    protected $listeners = ['conexaoAdicionada' => '$refresh'];

    public function mount(): void
    {
        $this->filtroDataInicio = now()->startOfMonth()->format('Y-m-d');
        $this->filtroDataFim    = now()->endOfMonth()->format('Y-m-d');
    }

    public function abrirConexao(int $id): void
    {
        $this->conexaoAberta = $this->conexaoAberta === $id ? null : $id;
    }

    public function sincronizar(int $id): void
    {
        $conexao = OpenFinanceConexao::doTime()->findOrFail($id);

        try {
            $service  = OpenFinanceServiceFactory::make($conexao);
            $resultado = $service->sincronizar($conexao);
            session()->flash('sucesso', "Sincronizado: {$resultado['contas']} conta(s) nova(s), {$resultado['transacoes']} transação(ões) nova(s).");
        } catch (\Throwable $e) {
            $conexao->update(['status' => 'ERRO', 'error_message' => $e->getMessage()]);
            session()->flash('erro', 'Erro ao sincronizar: ' . $e->getMessage());
        }
    }

    public function confirmarRevogacao(int $id): void
    {
        $this->confirmandoRevogacao = $id;
    }

    public function cancelarRevogacao(): void
    {
        $this->confirmandoRevogacao = null;
    }

    public function revogar(): void
    {
        $conexao = OpenFinanceConexao::doTime()->findOrFail($this->confirmandoRevogacao);

        try {
            $service = OpenFinanceServiceFactory::make($conexao);
            $service->revogar($conexao);
            session()->flash('sucesso', 'Conexão com ' . $conexao->nome_banco . ' revogada.');
        } catch (\Throwable $e) {
            $conexao->update(['status' => 'REVOGADA']);
        }

        $this->confirmandoRevogacao = null;
        $this->conexaoAberta = null;
    }

    public function importarTransacao(int $txId): void
    {
        $tx    = OpenFinanceTransacao::doTime()->with('conta.conexao')->findOrFail($txId);
        $conta = $tx->conta;
        $teamId = auth()->user()->currentTeam->id;

        $tipo = $tx->tipo === 'CREDITO' ? 'RECEBER' : 'PAGAR';

        $titulo = Titulo::create([
            'team_id'           => $teamId,
            'tipo'              => $tipo,
            'descricao'         => $tx->descricao ?: ($tx->nome_contraparte ?: 'Importado Open Finance'),
            'valor_original'    => $tx->valor,
            'valor_desconto'    => 0,
            'valor_acrescimo'   => 0,
            'valor_pago'        => $tx->valor,
            'data_emissao'      => $tx->data_transacao,
            'data_vencimento'   => $tx->data_transacao,
            'data_pagamento'    => $tx->data_lancamento ?: $tx->data_transacao,
            'data_competencia'  => $tx->data_transacao,
            'status'            => 'PAGO',
            'parcela_atual'     => 1,
            'total_parcelas'    => 1,
            'historico'         => 'Importado via Open Finance — ' . $conta->conexao->nome_banco,
        ]);

        $tx->update(['importada' => true, 'titulo_id' => $titulo->id]);

        session()->flash('sucesso', 'Transação importada como título #' . $titulo->id . '.');
    }

    public function render()
    {
        $teamId = auth()->user()->currentTeam->id;

        $conexoes = OpenFinanceConexao::doTime()
            ->with(['contas'])
            ->orderByDesc('updated_at')
            ->get();

        // Transações da conexão aberta
        $transacoes = collect();
        if ($this->conexaoAberta) {
            $contaIds = OpenFinanceConta::where('team_id', $teamId)
                ->where('conexao_id', $this->conexaoAberta)
                ->pluck('id');

            $transacoes = OpenFinanceTransacao::doTime()
                ->whereIn('conta_id', $contaIds)
                ->when($this->filtroTipo, fn($q) => $q->where('tipo', $this->filtroTipo))
                ->when($this->filtroDataInicio, fn($q) => $q->where('data_transacao', '>=', $this->filtroDataInicio))
                ->when($this->filtroDataFim,    fn($q) => $q->where('data_transacao', '<=', $this->filtroDataFim))
                ->orderByDesc('data_transacao')
                ->get();
        }

        // Totalizadores globais (período)
        $totalEntradas = OpenFinanceTransacao::doTime()
            ->where('tipo', 'CREDITO')
            ->where('data_transacao', '>=', $this->filtroDataInicio ?: now()->startOfMonth()->format('Y-m-d'))
            ->where('data_transacao', '<=', $this->filtroDataFim ?: now()->endOfMonth()->format('Y-m-d'))
            ->sum('valor');

        $totalSaidas = OpenFinanceTransacao::doTime()
            ->where('tipo', 'DEBITO')
            ->where('data_transacao', '>=', $this->filtroDataInicio ?: now()->startOfMonth()->format('Y-m-d'))
            ->where('data_transacao', '<=', $this->filtroDataFim ?: now()->endOfMonth()->format('Y-m-d'))
            ->sum('valor');

        $naoImportadas = OpenFinanceTransacao::doTime()->where('importada', false)->count();

        return view('livewire.open-finance.index', compact(
            'conexoes', 'transacoes', 'totalEntradas', 'totalSaidas', 'naoImportadas'
        ));
    }
}
