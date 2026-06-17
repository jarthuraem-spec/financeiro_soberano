<?php

namespace App\Http\Livewire\NfSe;

use App\Models\NfSe;
use Livewire\Component;

class Index extends Component
{
    public string $status = '';
    public string $busca = '';
    public string $estabelecimentoFiltro = '';
    public string $dataInicio = '';
    public string $dataFim = '';
    public ?int $confirmandoExclusao = null;

    protected $listeners = ['nfseEnviada' => '$refresh'];

    public function mount(): void
    {
        $this->dataInicio = now()->startOfMonth()->format('Y-m-d');
        $this->dataFim    = now()->endOfMonth()->format('Y-m-d');
    }

    public function confirmarExclusao(int $id): void
    {
        $this->confirmandoExclusao = $id;
    }

    public function cancelarExclusao(): void
    {
        $this->confirmandoExclusao = null;
    }

    public function excluir(): void
    {
        $nfse = NfSe::doTime()->findOrFail($this->confirmandoExclusao);
        abort_if($nfse->status === 'AUTORIZADA', 403, 'Cancele a NFS-e antes de excluir.');
        $nfse->delete();
        $this->confirmandoExclusao = null;
        session()->flash('sucesso', 'NFS-e excluída.');
    }

    public function render()
    {
        $nfses = NfSe::doTime()
            ->with(['estabelecimento', 'pessoa'])
            ->when($this->status, fn($q) => $q->where('status', $this->status))
            ->when($this->estabelecimentoFiltro, fn($q) => $q->where('estabelecimento_id', $this->estabelecimentoFiltro))
            ->when($this->busca, function ($q) {
                $q->where(function ($q) {
                    $q->where('discriminacao', 'like', "%{$this->busca}%")
                      ->orWhere('numero_nfse', 'like', "%{$this->busca}%")
                      ->orWhere('numero_rps', 'like', "%{$this->busca}%")
                      ->orWhere('tomador_razao_social', 'like', "%{$this->busca}%");
                });
            })
            ->when($this->dataInicio, fn($q) => $q->where('data_emissao', '>=', $this->dataInicio))
            ->when($this->dataFim,    fn($q) => $q->where('data_emissao', '<=', $this->dataFim))
            ->orderByDesc('data_emissao')
            ->orderByDesc('numero_rps')
            ->get();

        $estabelecimentos = \App\Models\Estabelecimento::doTime()->ativos()->orderBy('razao_social')->get(['id','razao_social','nome_fantasia']);

        $totalAutorizadas = NfSe::doTime()->where('status', 'AUTORIZADA')
            ->when($this->dataInicio, fn($q) => $q->where('data_emissao', '>=', $this->dataInicio))
            ->when($this->dataFim,    fn($q) => $q->where('data_emissao', '<=', $this->dataFim))
            ->sum('valor_servico');

        $totalIss = NfSe::doTime()->where('status', 'AUTORIZADA')
            ->when($this->dataInicio, fn($q) => $q->where('data_emissao', '>=', $this->dataInicio))
            ->when($this->dataFim,    fn($q) => $q->where('data_emissao', '<=', $this->dataFim))
            ->sum('valor_iss');

        return view('livewire.nf-se.index', compact('nfses', 'estabelecimentos', 'totalAutorizadas', 'totalIss'));
    }
}
