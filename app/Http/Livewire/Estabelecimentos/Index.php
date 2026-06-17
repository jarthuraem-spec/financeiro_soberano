<?php

namespace App\Http\Livewire\Estabelecimentos;

use App\Models\Estabelecimento;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $busca = '';
    public string $prefeitura = '';
    public string $ativo = '1';
    public ?int $confirmandoExclusao = null;

    protected $queryString = [
        'busca'      => ['except' => ''],
        'prefeitura' => ['except' => ''],
        'ativo'      => ['except' => '1'],
    ];

    public function updatingBusca(): void
    {
        $this->resetPage();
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
        Estabelecimento::doTime()->findOrFail($this->confirmandoExclusao)->delete();
        $this->confirmandoExclusao = null;
        session()->flash('sucesso', 'Estabelecimento excluído com sucesso.');
    }

    public function toggleAtivo(int $id): void
    {
        $est = Estabelecimento::doTime()->findOrFail($id);
        $est->update(['ativo' => !$est->ativo]);
    }

    public function render()
    {
        $estabelecimentos = Estabelecimento::doTime()
            ->when($this->busca, function ($q) {
                $q->where(function ($q) {
                    $q->where('razao_social', 'like', "%{$this->busca}%")
                      ->orWhere('nome_fantasia', 'like', "%{$this->busca}%")
                      ->orWhere('cnpj', 'like', "%{$this->busca}%");
                });
            })
            ->when($this->prefeitura, fn($q) => $q->where('prefeitura', $this->prefeitura))
            ->when($this->ativo !== '', fn($q) => $q->where('ativo', (bool) $this->ativo))
            ->orderBy('razao_social')
            ->paginate(15);

        return view('livewire.estabelecimentos.index', compact('estabelecimentos'));
    }
}
