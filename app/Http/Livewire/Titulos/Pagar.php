<?php

namespace App\Http\Livewire\Titulos;

use App\Models\ContaBancaria;
use App\Models\PagamentoTitulo;
use App\Models\Titulo;
use Livewire\Component;

class Pagar extends Component
{
    public ?int $tituloId = null;
    public ?Titulo $titulo = null;

    public string $data_pagamento = '';
    public string $valor = '';
    public string $desconto = '0.00';
    public string $acrescimo = '0.00';
    public ?int $conta_bancaria_id = null;
    public string $observacoes = '';

    protected $listeners = ['abrirPagamento' => 'abrir'];

    protected function rules(): array
    {
        return [
            'data_pagamento'    => 'required|date',
            'valor'             => 'required|numeric|min:0.01',
            'desconto'          => 'required|numeric|min:0',
            'acrescimo'         => 'required|numeric|min:0',
            'conta_bancaria_id' => 'nullable|exists:contas_bancarias,id',
            'observacoes'       => 'nullable|max:500',
        ];
    }

    public function abrir(int $id): void
    {
        $this->titulo = Titulo::doTime()->with('pagamentos')->findOrFail($id);
        $this->tituloId          = $id;
        $this->data_pagamento    = now()->format('Y-m-d');
        $this->valor             = number_format($this->titulo->saldo, 2, '.', '');
        $this->desconto          = '0.00';
        $this->acrescimo         = '0.00';
        $this->conta_bancaria_id = $this->titulo->conta_bancaria_id;
        $this->observacoes       = '';
        $this->resetValidation();
    }

    public function fechar(): void
    {
        $this->tituloId = null;
        $this->titulo   = null;
    }

    public function registrar(): void
    {
        $this->validate();

        $pagamento = PagamentoTitulo::create([
            'titulo_id'         => $this->titulo->id,
            'conta_bancaria_id' => $this->conta_bancaria_id ?: null,
            'valor'             => $this->valor,
            'desconto'          => $this->desconto,
            'acrescimo'         => $this->acrescimo,
            'data_pagamento'    => $this->data_pagamento,
            'observacoes'       => $this->observacoes ?: null,
        ]);

        // Recalcula totais no título
        $titulo = $this->titulo->fresh('pagamentos');
        $titulo->valor_pago      = $titulo->pagamentos->sum(fn($p) => $p->valor);
        $titulo->valor_desconto  = $titulo->pagamentos->sum('desconto');
        $titulo->valor_acrescimo = $titulo->pagamentos->sum('acrescimo');
        $titulo->data_pagamento  = $pagamento->data_pagamento;
        $titulo->recalcularStatus();
        $titulo->save();

        $this->fechar();
        $this->emitUp('tituloPago');
        session()->flash('sucesso', 'Baixa registrada com sucesso.');
    }

    public function render()
    {
        $contas = ContaBancaria::doTime()->ativas()->orderBy('nome_banco')->get(['id','nome_conta','nome_banco']);
        return view('livewire.titulos.pagar', compact('contas'));
    }
}
