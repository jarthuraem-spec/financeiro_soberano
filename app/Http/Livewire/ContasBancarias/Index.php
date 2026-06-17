<?php

namespace App\Http\Livewire\ContasBancarias;

use App\Models\ContaBancaria;
use Livewire\Component;

class Index extends Component
{
    public string $busca = '';
    public string $estabelecimentoFiltro = '';
    public string $ativo = '1';
    public ?int $confirmandoExclusao = null;

    protected $queryString = [
        'busca'                => ['except' => ''],
        'estabelecimentoFiltro'=> ['except' => ''],
        'ativo'                => ['except' => '1'],
    ];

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
        ContaBancaria::doTime()->findOrFail($this->confirmandoExclusao)->delete();
        $this->confirmandoExclusao = null;
        session()->flash('sucesso', 'Conta bancária excluída com sucesso.');
    }

    public function toggleAtivo(int $id): void
    {
        $conta = ContaBancaria::doTime()->findOrFail($id);
        $conta->update(['ativo' => !$conta->ativo]);
    }

    public function render()
    {
        $contas = ContaBancaria::doTime()
            ->with('estabelecimento')
            ->when($this->busca, function ($q) {
                $q->where(function ($q) {
                    $q->where('nome_conta', 'like', "%{$this->busca}%")
                      ->orWhere('nome_banco', 'like', "%{$this->busca}%")
                      ->orWhere('conta', 'like', "%{$this->busca}%");
                });
            })
            ->when($this->estabelecimentoFiltro, fn($q) => $q->where('estabelecimento_id', $this->estabelecimentoFiltro))
            ->when($this->ativo !== '', fn($q) => $q->where('ativo', (bool) $this->ativo))
            ->orderBy('nome_banco')
            ->orderBy('nome_conta')
            ->get();

        $estabelecimentos = \App\Models\Estabelecimento::doTime()
            ->ativos()
            ->orderBy('razao_social')
            ->get(['id', 'razao_social', 'nome_fantasia']);

        return view('livewire.contas-bancarias.index', compact('contas', 'estabelecimentos'));
    }
}
