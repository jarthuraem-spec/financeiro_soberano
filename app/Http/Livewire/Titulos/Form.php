<?php

namespace App\Http\Livewire\Titulos;

use App\Models\ContaBancaria;
use App\Models\Estabelecimento;
use App\Models\Pessoa;
use App\Models\PlanoContas;
use App\Models\Titulo;
use Illuminate\Support\Str;
use Livewire\Component;

class Form extends Component
{
    public ?Titulo $titulo = null;

    public string $tipo = 'PAGAR';
    public ?int $estabelecimento_id = null;
    public ?int $pessoa_id = null;
    public ?int $conta_bancaria_id = null;
    public ?int $plano_conta_id = null;
    public string $numero_documento = '';
    public string $descricao = '';
    public string $categoria = '';
    public string $valor_original = '';
    public string $data_emissao = '';
    public string $data_vencimento = '';
    public string $data_competencia = '';
    public string $observacoes = '';

    // Parcelamento
    public bool $parcelar = false;
    public int $total_parcelas = 2;
    public int $intervalo_dias = 30;

    protected function rules(): array
    {
        return [
            'tipo'               => 'required|in:PAGAR,RECEBER',
            'estabelecimento_id' => 'nullable|exists:estabelecimentos,id',
            'pessoa_id'          => 'nullable|exists:pessoas,id',
            'conta_bancaria_id'  => 'nullable|exists:contas_bancarias,id',
            'plano_conta_id'     => 'nullable|exists:plano_contas,id',
            'numero_documento'   => 'nullable|max:50',
            'descricao'          => 'required|max:255',
            'categoria'          => 'nullable|max:100',
            'valor_original'     => 'required|numeric|min:0.01',
            'data_emissao'       => 'required|date',
            'data_vencimento'    => 'required|date',
            'data_competencia'   => 'nullable|date',
            'total_parcelas'     => 'required_if:parcelar,true|integer|min:2|max:360',
            'intervalo_dias'     => 'required_if:parcelar,true|integer|min:1|max:365',
            'observacoes'        => 'nullable|max:1000',
        ];
    }

    protected $validationAttributes = [
        'valor_original'  => 'valor',
        'data_emissao'    => 'data de emissão',
        'data_vencimento' => 'data de vencimento',
        'total_parcelas'  => 'número de parcelas',
        'intervalo_dias'  => 'intervalo em dias',
    ];

    public function mount(?Titulo $titulo = null): void
    {
        $this->titulo = $titulo;

        if ($titulo && $titulo->exists) {
            $this->tipo               = $titulo->tipo;
            $this->estabelecimento_id = $titulo->estabelecimento_id;
            $this->pessoa_id          = $titulo->pessoa_id;
            $this->conta_bancaria_id  = $titulo->conta_bancaria_id;
            $this->plano_conta_id     = $titulo->plano_conta_id;
            $this->numero_documento   = $titulo->numero_documento ?? '';
            $this->descricao          = $titulo->descricao;
            $this->categoria          = $titulo->categoria ?? '';
            $this->valor_original     = $titulo->valor_original;
            $this->data_emissao       = $titulo->data_emissao ? $titulo->data_emissao->format('Y-m-d') : '';
            $this->data_vencimento    = $titulo->data_vencimento ? $titulo->data_vencimento->format('Y-m-d') : '';
            $this->data_competencia   = $titulo->data_competencia ? $titulo->data_competencia->format('Y-m-d') : '';
            $this->observacoes        = $titulo->observacoes ?? '';
        } else {
            $this->data_emissao    = now()->format('Y-m-d');
            $this->data_vencimento = now()->addDays(30)->format('Y-m-d');
            $this->data_competencia = now()->format('Y-m-d');
        }
    }

    public function salvar(): void
    {
        $this->validate();

        $teamId = auth()->user()->currentTeam->id;

        $dadosBase = [
            'team_id'            => $teamId,
            'estabelecimento_id' => $this->estabelecimento_id ?: null,
            'pessoa_id'          => $this->pessoa_id ?: null,
            'conta_bancaria_id'  => $this->conta_bancaria_id ?: null,
            'plano_conta_id'     => $this->plano_conta_id ?: null,
            'tipo'               => $this->tipo,
            'numero_documento'   => $this->numero_documento ?: null,
            'descricao'          => $this->descricao,
            'categoria'          => $this->categoria ?: null,
            'valor_original'     => $this->valor_original,
            'data_emissao'       => $this->data_emissao,
            'data_competencia'   => $this->data_competencia ?: null,
            'status'             => 'ABERTO',
            'observacoes'        => $this->observacoes ?: null,
        ];

        if ($this->titulo && $this->titulo->exists) {
            // Edição — atualiza somente este título
            $this->titulo->update(array_merge($dadosBase, [
                'data_vencimento' => $this->data_vencimento,
            ]));
            $this->titulo->recalcularStatus();
            $this->titulo->save();
            session()->flash('sucesso', 'Título atualizado com sucesso.');
        } elseif ($this->parcelar) {
            // Criação parcelada
            $grupo = (string) Str::uuid();
            $total = $this->total_parcelas;
            $venc  = \Carbon\Carbon::createFromFormat('Y-m-d', $this->data_vencimento);

            for ($i = 1; $i <= $total; $i++) {
                Titulo::create(array_merge($dadosBase, [
                    'data_vencimento' => $venc->format('Y-m-d'),
                    'parcela_atual'   => $i,
                    'total_parcelas'  => $total,
                    'grupo_parcelas'  => $grupo,
                    'descricao'       => "{$this->descricao} ({$i}/{$total})",
                ]));
                $venc->addDays($this->intervalo_dias);
            }
            session()->flash('sucesso', "{$total} parcelas criadas com sucesso.");
        } else {
            Titulo::create(array_merge($dadosBase, [
                'data_vencimento' => $this->data_vencimento,
                'parcela_atual'   => 1,
                'total_parcelas'  => 1,
            ]));
            session()->flash('sucesso', 'Título cadastrado com sucesso.');
        }

        $this->redirect(route('titulos.index'));
    }

    public function render()
    {
        $pessoas = Pessoa::doTime()->ativos()->orderBy('nome')->get(['id','nome','tipo']);
        $estabelecimentos = Estabelecimento::doTime()->ativos()->orderBy('razao_social')->get(['id','razao_social','nome_fantasia']);
        $contas = ContaBancaria::doTime()->ativas()->orderBy('nome_banco')->get(['id','nome_conta','nome_banco','agencia','conta']);
        $planoContas = PlanoContas::doTime()->aceita()->orderBy('codigo')->get(['id','codigo','nome']);

        return view('livewire.titulos.form', compact('pessoas','estabelecimentos','contas','planoContas'));
    }
}
