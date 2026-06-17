<?php

namespace App\Http\Livewire\Pessoas;

use App\Models\Pessoa;
use Livewire\Component;

class Form extends Component
{
    public ?Pessoa $pessoa = null;

    public string $tipo = 'PF';
    public string $nome = '';
    public string $nome_fantasia = '';
    public string $cpf = '';
    public string $cnpj = '';
    public string $rg = '';
    public string $ie = '';
    public string $im = '';
    public string $data_nascimento = '';
    public string $email = '';
    public string $telefone = '';
    public string $celular = '';
    public string $site = '';
    public string $cep = '';
    public string $logradouro = '';
    public string $numero = '';
    public string $complemento = '';
    public string $bairro = '';
    public string $cidade = '';
    public string $uf = '';
    public bool $ativo = true;
    public string $observacoes = '';

    protected function rules(): array
    {
        return [
            'tipo'           => 'required|in:PF,PJ',
            'nome'           => 'required|min:2|max:200',
            'nome_fantasia'  => 'nullable|max:200',
            'cpf'            => 'nullable|max:14',
            'cnpj'           => 'nullable|max:18',
            'rg'             => 'nullable|max:20',
            'ie'             => 'nullable|max:20',
            'im'             => 'nullable|max:20',
            'data_nascimento'=> 'nullable|date',
            'email'          => 'nullable|email|max:200',
            'telefone'       => 'nullable|max:20',
            'celular'        => 'nullable|max:20',
            'site'           => 'nullable|max:200',
            'cep'            => 'nullable|max:9',
            'logradouro'     => 'nullable|max:200',
            'numero'         => 'nullable|max:20',
            'complemento'    => 'nullable|max:100',
            'bairro'         => 'nullable|max:100',
            'cidade'         => 'nullable|max:100',
            'uf'             => 'nullable|max:2',
            'ativo'          => 'boolean',
            'observacoes'    => 'nullable|max:1000',
        ];
    }

    protected $validationAttributes = [
        'nome'           => 'nome',
        'email'          => 'e-mail',
        'data_nascimento'=> 'data de nascimento',
        'nome_fantasia'  => 'nome fantasia',
    ];

    public function mount(?Pessoa $pessoa = null): void
    {
        $this->pessoa = $pessoa;

        if ($pessoa && $pessoa->exists) {
            $this->tipo           = $pessoa->tipo;
            $this->nome           = $pessoa->nome;
            $this->nome_fantasia  = $pessoa->nome_fantasia ?? '';
            $this->cpf            = $pessoa->cpf ?? '';
            $this->cnpj           = $pessoa->cnpj ?? '';
            $this->rg             = $pessoa->rg ?? '';
            $this->ie             = $pessoa->ie ?? '';
            $this->im             = $pessoa->im ?? '';
            $this->data_nascimento= $pessoa->data_nascimento ? $pessoa->data_nascimento->format('Y-m-d') : '';
            $this->email          = $pessoa->email ?? '';
            $this->telefone       = $pessoa->telefone ?? '';
            $this->celular        = $pessoa->celular ?? '';
            $this->site           = $pessoa->site ?? '';
            $this->cep            = $pessoa->cep ?? '';
            $this->logradouro     = $pessoa->logradouro ?? '';
            $this->numero         = $pessoa->numero ?? '';
            $this->complemento    = $pessoa->complemento ?? '';
            $this->bairro         = $pessoa->bairro ?? '';
            $this->cidade         = $pessoa->cidade ?? '';
            $this->uf             = $pessoa->uf ?? '';
            $this->ativo          = $pessoa->ativo;
            $this->observacoes    = $pessoa->observacoes ?? '';
        }
    }

    public function buscarCep(): void
    {
        $cep = preg_replace('/\D/', '', $this->cep);
        if (strlen($cep) !== 8) {
            return;
        }

        $response = @file_get_contents("https://viacep.com.br/ws/{$cep}/json/");
        if (!$response) {
            return;
        }

        $dados = json_decode($response, true);
        if (isset($dados['erro'])) {
            return;
        }

        $this->logradouro = $dados['logradouro'] ?? '';
        $this->bairro     = $dados['bairro'] ?? '';
        $this->cidade     = $dados['localidade'] ?? '';
        $this->uf         = $dados['uf'] ?? '';
    }

    public function salvar(): void
    {
        $this->validate();

        $dados = [
            'team_id'        => auth()->user()->currentTeam->id,
            'tipo'           => $this->tipo,
            'nome'           => $this->nome,
            'nome_fantasia'  => $this->nome_fantasia ?: null,
            'cpf'            => $this->cpf ?: null,
            'cnpj'           => $this->cnpj ?: null,
            'rg'             => $this->rg ?: null,
            'ie'             => $this->ie ?: null,
            'im'             => $this->im ?: null,
            'data_nascimento'=> $this->data_nascimento ?: null,
            'email'          => $this->email ?: null,
            'telefone'       => $this->telefone ?: null,
            'celular'        => $this->celular ?: null,
            'site'           => $this->site ?: null,
            'cep'            => $this->cep ?: null,
            'logradouro'     => $this->logradouro ?: null,
            'numero'         => $this->numero ?: null,
            'complemento'    => $this->complemento ?: null,
            'bairro'         => $this->bairro ?: null,
            'cidade'         => $this->cidade ?: null,
            'uf'             => $this->uf ?: null,
            'ativo'          => $this->ativo,
            'observacoes'    => $this->observacoes ?: null,
        ];

        if ($this->pessoa && $this->pessoa->exists) {
            $this->pessoa->update($dados);
            session()->flash('sucesso', 'Pessoa atualizada com sucesso.');
        } else {
            Pessoa::create($dados);
            session()->flash('sucesso', 'Pessoa cadastrada com sucesso.');
        }

        $this->redirect(route('pessoas.index'));
    }

    public function render()
    {
        return view('livewire.pessoas.form');
    }
}
