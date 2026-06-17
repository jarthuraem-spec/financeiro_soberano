<?php

namespace App\Http\Livewire\Titulos;

use App\Models\Titulo;
use Livewire\Component;

class Index extends Component
{
    public string $tipo = '';
    public string $status = '';
    public string $busca = '';
    public string $dataInicio = '';
    public string $dataFim = '';
    public string $estabelecimentoFiltro = '';

    public ?int $confirmandoExclusao = null;
    public ?int $tituloCancelando = null;

    protected $queryString = [
        'tipo'                  => ['except' => ''],
        'status'                => ['except' => ''],
        'busca'                 => ['except' => ''],
        'dataInicio'            => ['except' => ''],
        'dataFim'               => ['except' => ''],
        'estabelecimentoFiltro' => ['except' => ''],
    ];

    public function mount(): void
    {
        $this->dataInicio = now()->startOfMonth()->format('Y-m-d');
        $this->dataFim    = now()->endOfMonth()->format('Y-m-d');
    }

    public function confirmarExclusao(int $id): void
    {
        $this->confirmandoExclusao = $id;
        $this->tituloCancelando    = null;
    }

    public function cancelarAcao(): void
    {
        $this->confirmandoExclusao = null;
        $this->tituloCancelando    = null;
    }

    public function excluir(): void
    {
        Titulo::doTime()->findOrFail($this->confirmandoExclusao)->delete();
        $this->confirmandoExclusao = null;
        session()->flash('sucesso', 'Título excluído com sucesso.');
    }

    public function confirmarCancelamento(int $id): void
    {
        $this->tituloCancelando    = $id;
        $this->confirmandoExclusao = null;
    }

    public function cancelarTitulo(): void
    {
        $titulo = Titulo::doTime()->findOrFail($this->tituloCancelando);
        $titulo->update(['status' => 'CANCELADO']);
        $this->tituloCancelando = null;
        session()->flash('sucesso', 'Título cancelado com sucesso.');
    }

    private function baseQuery()
    {
        return Titulo::doTime()
            ->with(['pessoa', 'estabelecimento', 'contaBancaria'])
            ->when($this->tipo,   fn($q) => $q->where('tipo', $this->tipo))
            ->when($this->status, fn($q) => $q->where('status', $this->status))
            ->when($this->estabelecimentoFiltro, fn($q) => $q->where('estabelecimento_id', $this->estabelecimentoFiltro))
            ->when($this->busca, function ($q) {
                $q->where(function ($q) {
                    $q->where('descricao', 'like', "%{$this->busca}%")
                      ->orWhere('numero_documento', 'like', "%{$this->busca}%")
                      ->orWhereHas('pessoa', fn($q2) => $q2->where('nome', 'like', "%{$this->busca}%"));
                });
            })
            ->when($this->dataInicio, fn($q) => $q->where('data_vencimento', '>=', $this->dataInicio))
            ->when($this->dataFim,    fn($q) => $q->where('data_vencimento', '<=', $this->dataFim));
    }

    public function render()
    {
        $base   = $this->baseQuery();
        $titulos = (clone $base)->orderBy('data_vencimento')->get();

        $totalPagar    = (clone $base)->where('tipo', 'PAGAR')->whereIn('status', ['ABERTO','PARCIAL','VENCIDO'])->sum('valor_original');
        $totalReceber  = (clone $base)->where('tipo', 'RECEBER')->whereIn('status', ['ABERTO','PARCIAL','VENCIDO'])->sum('valor_original');
        $totalVencidos = (clone $base)->where('status', 'VENCIDO')->sum('valor_original');
        $totalPagos    = (clone $base)->where('status', 'PAGO')->sum('valor_pago');

        $estabelecimentos = \App\Models\Estabelecimento::doTime()->ativos()->orderBy('razao_social')->get(['id','razao_social','nome_fantasia']);

        return view('livewire.titulos.index', compact(
            'titulos', 'totalPagar', 'totalReceber', 'totalVencidos', 'totalPagos', 'estabelecimentos'
        ));
    }
}
