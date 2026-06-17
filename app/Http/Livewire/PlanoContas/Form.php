<?php

namespace App\Http\Livewire\PlanoContas;

use App\Models\PlanoContas;
use Livewire\Component;

class Form extends Component
{
    public ?PlanoContas $conta = null;
    public ?int $parent_id = null;

    public string $codigo = '';
    public string $nome = '';
    public string $tipo = 'ATIVO';
    public string $natureza = 'DEVEDORA';
    public bool $aceita_lancamento = false;
    public bool $ativo = true;

    protected function rules(): array
    {
        $contaId = $this->conta && $this->conta->exists ? $this->conta->id : 'NULL';

        return [
            'codigo'           => "required|max:20|unique:plano_contas,codigo,{$contaId},id,team_id," . auth()->user()->currentTeam->id,
            'nome'             => 'required|min:2|max:200',
            'tipo'             => 'required|in:ATIVO,PASSIVO,PATRIMONIO,RECEITA,DESPESA,CUSTO',
            'natureza'         => 'required|in:DEVEDORA,CREDORA',
            'aceita_lancamento'=> 'boolean',
            'ativo'            => 'boolean',
        ];
    }

    protected $validationAttributes = [
        'codigo'           => 'código',
        'nome'             => 'nome',
        'tipo'             => 'tipo',
        'natureza'         => 'natureza',
        'aceita_lancamento'=> 'aceita lançamento',
    ];

    public function mount(?PlanoContas $conta = null, ?int $parentId = null): void
    {
        $this->conta = $conta;

        if ($conta && $conta->exists) {
            $this->parent_id        = $conta->parent_id;
            $this->codigo           = $conta->codigo;
            $this->nome             = $conta->nome;
            $this->tipo             = $conta->tipo;
            $this->natureza         = $conta->natureza;
            $this->aceita_lancamento= $conta->aceita_lancamento;
            $this->ativo            = $conta->ativo;
        } elseif ($parentId) {
            $parent = PlanoContas::find($parentId);
            if ($parent) {
                $this->parent_id = $parentId;
                $this->tipo      = $parent->tipo;
                $this->natureza  = $parent->natureza;
                // Sugere o próximo código baseado no pai
                $ultimo = PlanoContas::where('parent_id', $parentId)
                    ->orderBy('codigo', 'desc')
                    ->first();
                if ($ultimo) {
                    $partes = explode('.', $ultimo->codigo);
                    $partes[count($partes) - 1] = (int) end($partes) + 1;
                    $this->codigo = implode('.', $partes);
                } else {
                    $this->codigo = $parent->codigo . '.1';
                }
            }
        }
    }

    public function updatedTipo(string $valor): void
    {
        $this->natureza = PlanoContas::$naturezaPorTipo[$valor] ?? 'DEVEDORA';
    }

    public function salvar(): void
    {
        $this->validate();

        $nivel = $this->parent_id
            ? (PlanoContas::find($this->parent_id)->nivel + 1)
            : 1;

        $dados = [
            'team_id'          => auth()->user()->currentTeam->id,
            'parent_id'        => $this->parent_id ?: null,
            'codigo'           => $this->codigo,
            'nome'             => $this->nome,
            'tipo'             => $this->tipo,
            'natureza'         => $this->natureza,
            'nivel'            => $nivel,
            'aceita_lancamento'=> $this->aceita_lancamento,
            'ativo'            => $this->ativo,
        ];

        if ($this->conta && $this->conta->exists) {
            $this->conta->update($dados);
            session()->flash('sucesso', 'Conta atualizada com sucesso.');
        } else {
            PlanoContas::create($dados);
            session()->flash('sucesso', 'Conta criada com sucesso.');
        }

        $this->redirect(route('plano-contas.index'));
    }

    public function render()
    {
        $pais = PlanoContas::doTime()
            ->where('aceita_lancamento', false)
            ->when($this->conta && $this->conta->exists, fn($q) => $q->where('id', '!=', $this->conta->id))
            ->orderBy('codigo')
            ->get(['id', 'codigo', 'nome', 'nivel']);

        return view('livewire.plano-contas.form', compact('pais'));
    }
}
