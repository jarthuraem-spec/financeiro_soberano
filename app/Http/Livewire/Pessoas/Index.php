<?php

namespace App\Http\Livewire\Pessoas;

use App\Models\Pessoa;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $busca = '';
    public string $tipo = '';
    public string $ativo = '1';
    public ?int $confirmandoExclusao = null;

    protected $queryString = [
        'busca' => ['except' => ''],
        'tipo'  => ['except' => ''],
        'ativo' => ['except' => '1'],
    ];

    public function updatingBusca(): void
    {
        $this->resetPage();
    }

    public function updatingTipo(): void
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
        Pessoa::doTime()->findOrFail($this->confirmandoExclusao)->delete();
        $this->confirmandoExclusao = null;
        session()->flash('sucesso', 'Pessoa excluída com sucesso.');
    }

    public function toggleAtivo(int $id): void
    {
        $pessoa = Pessoa::doTime()->findOrFail($id);
        $pessoa->update(['ativo' => !$pessoa->ativo]);
    }

    public function render()
    {
        $pessoas = Pessoa::doTime()
            ->when($this->busca, function ($q) {
                $q->where(function ($q) {
                    $q->where('nome', 'like', "%{$this->busca}%")
                      ->orWhere('nome_fantasia', 'like', "%{$this->busca}%")
                      ->orWhere('cpf', 'like', "%{$this->busca}%")
                      ->orWhere('cnpj', 'like', "%{$this->busca}%")
                      ->orWhere('email', 'like', "%{$this->busca}%");
                });
            })
            ->when($this->tipo, fn($q) => $q->where('tipo', $this->tipo))
            ->when($this->ativo !== '', fn($q) => $q->where('ativo', (bool) $this->ativo))
            ->orderBy('nome')
            ->paginate(15);

        return view('livewire.pessoas.index', compact('pessoas'));
    }
}
