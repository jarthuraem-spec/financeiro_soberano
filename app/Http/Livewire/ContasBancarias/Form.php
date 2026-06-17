<?php

namespace App\Http\Livewire\ContasBancarias;

use App\Models\ContaBancaria;
use App\Models\Estabelecimento;
use Livewire\Component;

class Form extends Component
{
    public ?ContaBancaria $conta = null;

    public ?int $estabelecimento_id = null;
    public string $codigo_banco = '';
    public string $nome_banco = '';
    public string $nome_conta = '';
    public string $agencia = '';
    public string $agencia_digito = '';
    public string $conta_num = '';
    public string $conta_digito = '';
    public string $tipo_conta = 'CORRENTE';
    public string $nome_titular = '';
    public string $cpf_cnpj_titular = '';
    public string $saldo_inicial = '0.00';
    public string $data_saldo_inicial = '';
    public string $pix_chave = '';
    public string $pix_tipo = '';
    public string $convenio = '';
    public string $carteira = '';
    public string $variacao_carteira = '';
    public bool $ativo = true;
    public string $observacoes = '';

    protected function rules(): array
    {
        return [
            'estabelecimento_id'  => 'nullable|exists:estabelecimentos,id',
            'codigo_banco'        => 'required|max:10',
            'nome_banco'          => 'required|max:100',
            'nome_conta'          => 'required|max:100',
            'agencia'             => 'required|max:10',
            'agencia_digito'      => 'nullable|max:2',
            'conta_num'           => 'required|max:20',
            'conta_digito'        => 'nullable|max:2',
            'tipo_conta'          => 'required|in:CORRENTE,POUPANCA,PAGAMENTO,INVESTIMENTO',
            'nome_titular'        => 'nullable|max:200',
            'cpf_cnpj_titular'    => 'nullable|max:18',
            'saldo_inicial'       => 'required|numeric',
            'data_saldo_inicial'  => 'nullable|date',
            'pix_chave'           => 'nullable|max:100',
            'pix_tipo'            => 'nullable|in:CPF,CNPJ,EMAIL,TELEFONE,ALEATORIA',
            'convenio'            => 'nullable|max:20',
            'carteira'            => 'nullable|max:10',
            'variacao_carteira'   => 'nullable|max:5',
            'ativo'               => 'boolean',
            'observacoes'         => 'nullable|max:1000',
        ];
    }

    protected $validationAttributes = [
        'codigo_banco'  => 'banco',
        'nome_conta'    => 'nome da conta',
        'conta_num'     => 'número da conta',
        'saldo_inicial' => 'saldo inicial',
    ];

    public function mount(?ContaBancaria $conta = null): void
    {
        $this->conta = $conta;

        if ($conta && $conta->exists) {
            $this->estabelecimento_id  = $conta->estabelecimento_id;
            $this->codigo_banco        = $conta->codigo_banco;
            $this->nome_banco          = $conta->nome_banco;
            $this->nome_conta          = $conta->nome_conta;
            $this->agencia             = $conta->agencia;
            $this->agencia_digito      = $conta->agencia_digito ?? '';
            $this->conta_num           = $conta->conta;
            $this->conta_digito        = $conta->conta_digito ?? '';
            $this->tipo_conta          = $conta->tipo_conta;
            $this->nome_titular        = $conta->nome_titular ?? '';
            $this->cpf_cnpj_titular    = $conta->cpf_cnpj_titular ?? '';
            $this->saldo_inicial       = $conta->saldo_inicial;
            $this->data_saldo_inicial  = $conta->data_saldo_inicial ? $conta->data_saldo_inicial->format('Y-m-d') : '';
            $this->pix_chave           = $conta->pix_chave ?? '';
            $this->pix_tipo            = $conta->pix_tipo ?? '';
            $this->convenio            = $conta->convenio ?? '';
            $this->carteira            = $conta->carteira ?? '';
            $this->variacao_carteira   = $conta->variacao_carteira ?? '';
            $this->ativo               = $conta->ativo;
            $this->observacoes         = $conta->observacoes ?? '';
        } else {
            $this->data_saldo_inicial = now()->format('Y-m-d');
        }
    }

    public function updatedCodigoBanco(string $codigo): void
    {
        $this->nome_banco = ContaBancaria::$bancos[$codigo] ?? '';
    }

    public function salvar(): void
    {
        $this->validate();

        $dados = [
            'team_id'             => auth()->user()->currentTeam->id,
            'estabelecimento_id'  => $this->estabelecimento_id ?: null,
            'codigo_banco'        => $this->codigo_banco,
            'nome_banco'          => $this->nome_banco,
            'nome_conta'          => $this->nome_conta,
            'agencia'             => $this->agencia,
            'agencia_digito'      => $this->agencia_digito ?: null,
            'conta'               => $this->conta_num,
            'conta_digito'        => $this->conta_digito ?: null,
            'tipo_conta'          => $this->tipo_conta,
            'nome_titular'        => $this->nome_titular ?: null,
            'cpf_cnpj_titular'    => $this->cpf_cnpj_titular ?: null,
            'saldo_inicial'       => $this->saldo_inicial,
            'data_saldo_inicial'  => $this->data_saldo_inicial ?: null,
            'pix_chave'           => $this->pix_chave ?: null,
            'pix_tipo'            => $this->pix_tipo ?: null,
            'convenio'            => $this->convenio ?: null,
            'carteira'            => $this->carteira ?: null,
            'variacao_carteira'   => $this->variacao_carteira ?: null,
            'ativo'               => $this->ativo,
            'observacoes'         => $this->observacoes ?: null,
        ];

        if ($this->conta && $this->conta->exists) {
            $this->conta->update($dados);
            session()->flash('sucesso', 'Conta bancária atualizada com sucesso.');
        } else {
            ContaBancaria::create($dados);
            session()->flash('sucesso', 'Conta bancária cadastrada com sucesso.');
        }

        $this->redirect(route('contas-bancarias.index'));
    }

    public function render()
    {
        $estabelecimentos = Estabelecimento::doTime()
            ->ativos()
            ->orderBy('razao_social')
            ->get(['id', 'razao_social', 'nome_fantasia']);

        return view('livewire.contas-bancarias.form', [
            'estabelecimentos' => $estabelecimentos,
            'bancos'           => ContaBancaria::$bancos,
        ]);
    }
}
