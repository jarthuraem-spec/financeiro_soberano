<?php

namespace App\Http\Livewire\PlanoContas;

use App\Models\PlanoContas;
use Livewire\Component;

class Index extends Component
{
    public string $busca = '';
    public bool $mostrarInativos = false;
    public ?int $confirmandoExclusao = null;
    public array $expandidos = [];

    public function mount(): void
    {
        // Expande o primeiro nível por padrão
        $this->expandidos = PlanoContas::doTime()
            ->whereNull('parent_id')
            ->pluck('id')
            ->toArray();
    }

    public function toggleExpandir(int $id): void
    {
        if (in_array($id, $this->expandidos)) {
            $this->expandidos = array_values(array_filter($this->expandidos, fn($i) => $i !== $id));
        } else {
            $this->expandidos[] = $id;
        }
    }

    public function expandirTudo(): void
    {
        $this->expandidos = PlanoContas::doTime()->pluck('id')->toArray();
    }

    public function recolherTudo(): void
    {
        $this->expandidos = [];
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
        $conta = PlanoContas::doTime()->findOrFail($this->confirmandoExclusao);

        if ($conta->temFilhos()) {
            session()->flash('erro', 'Não é possível excluir uma conta que possui sub-contas.');
            $this->confirmandoExclusao = null;
            return;
        }

        $conta->delete();
        $this->confirmandoExclusao = null;
        session()->flash('sucesso', 'Conta excluída com sucesso.');
    }

    public function toggleAtivo(int $id): void
    {
        $conta = PlanoContas::doTime()->findOrFail($id);
        $conta->update(['ativo' => !$conta->ativo]);
    }

    private function buscarContas(): \Illuminate\Database\Eloquent\Collection
    {
        return PlanoContas::doTime()
            ->when(!$this->mostrarInativos, fn($q) => $q->where('ativo', true))
            ->orderBy('codigo')
            ->get();
    }

    private function construirArvore($contas, ?int $parentId = null): array
    {
        return $contas
            ->where('parent_id', $parentId)
            ->map(function ($conta) use ($contas) {
                $conta->_filhos = $this->construirArvore($contas, $conta->id);
                return $conta;
            })
            ->values()
            ->all();
    }

    public function render()
    {
        $contas = $this->buscarContas();

        if ($this->busca) {
            $termoBusca = mb_strtolower($this->busca);
            $contas = $contas->filter(function ($c) use ($termoBusca) {
                return str_contains(mb_strtolower($c->nome), $termoBusca)
                    || str_contains($c->codigo, $termoBusca);
            });
            $arvore = $this->construirArvore($contas->values());
        } else {
            $arvore = $this->construirArvore($contas);
        }

        return view('livewire.plano-contas.index', [
            'arvore'    => $arvore,
            'expandidos'=> $this->expandidos,
        ]);
    }
}
