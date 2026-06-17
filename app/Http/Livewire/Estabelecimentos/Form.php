<?php

namespace App\Http\Livewire\Estabelecimentos;

use App\Models\Estabelecimento;
use App\Models\Pessoa;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class Form extends Component
{
    use WithFileUploads;

    public ?Estabelecimento $estabelecimento = null;

    // Identificação
    public string $razao_social = '';
    public string $nome_fantasia = '';
    public string $cnpj = '';
    public string $im = '';
    public string $ie = '';

    // Fiscal
    public string $regime_tributario = 'SIMPLES_NACIONAL';
    public string $prefeitura = 'SAO_PAULO';
    public string $municipio_ibge = '';
    public string $codigo_servico = '';
    public string $descricao_servico = '';
    public string $aliquota_iss = '2.00';
    public bool $optante_simples = true;
    public bool $incentivador_cultural = false;

    // Acesso prefeitura
    public string $login_prefeitura = '';
    public string $senha_prefeitura = '';
    public bool $alterarSenha = false;

    // Certificado digital
    public $certificado_digital = null;
    public string $senha_certificado = '';
    public bool $alterarSenhaCertificado = false;
    public string $ambiente_nfse = 'HOMOLOGACAO';

    // Contato
    public string $email = '';
    public string $telefone = '';
    public string $site = '';

    // Endereço
    public string $cep = '';
    public string $logradouro = '';
    public string $numero = '';
    public string $complemento = '';
    public string $bairro = '';
    public string $cidade = '';
    public string $uf = '';

    // Controle
    public ?int $pessoa_id = null;
    public bool $ativo = true;
    public string $observacoes = '';
    public $logo = null;

    protected function rules(): array
    {
        $id = $this->estabelecimento && $this->estabelecimento->exists
            ? $this->estabelecimento->id
            : 'NULL';

        return [
            'razao_social'        => 'required|min:2|max:200',
            'nome_fantasia'       => 'nullable|max:200',
            'cnpj'                => "required|max:18|unique:estabelecimentos,cnpj,{$id}",
            'im'                  => 'nullable|max:20',
            'ie'                  => 'nullable|max:20',
            'regime_tributario'   => 'required|in:SIMPLES_NACIONAL,MEI,LUCRO_PRESUMIDO,LUCRO_REAL',
            'prefeitura'          => 'required|in:SAO_PAULO,GUARULHOS,OUTRA',
            'municipio_ibge'      => 'nullable|max:10',
            'codigo_servico'      => 'nullable|max:10',
            'descricao_servico'   => 'nullable|max:500',
            'aliquota_iss'        => 'required|numeric|min:0|max:100',
            'optante_simples'     => 'boolean',
            'incentivador_cultural'=> 'boolean',
            'login_prefeitura'    => 'nullable|max:100',
            'senha_prefeitura'    => $this->alterarSenha ? 'required|min:4' : 'nullable',
            'email'               => 'nullable|email|max:200',
            'telefone'            => 'nullable|max:20',
            'site'                => 'nullable|max:200',
            'cep'                 => 'nullable|max:9',
            'logradouro'          => 'nullable|max:200',
            'numero'              => 'nullable|max:20',
            'complemento'         => 'nullable|max:100',
            'bairro'              => 'nullable|max:100',
            'cidade'              => 'nullable|max:100',
            'uf'                  => 'nullable|max:2',
            'logo'                      => 'nullable|image|max:1024',
            'ativo'                     => 'boolean',
            'observacoes'               => 'nullable|max:1000',
            'certificado_digital'       => 'nullable|file|max:2048|mimes:pfx,p12',
            'senha_certificado'         => $this->alterarSenhaCertificado ? 'required|min:1' : 'nullable',
            'ambiente_nfse'             => 'required|in:PRODUCAO,HOMOLOGACAO',
        ];
    }

    public function mount(?Estabelecimento $estabelecimento = null): void
    {
        $this->estabelecimento = $estabelecimento;

        if ($estabelecimento && $estabelecimento->exists) {
            $this->razao_social        = $estabelecimento->razao_social;
            $this->nome_fantasia       = $estabelecimento->nome_fantasia ?? '';
            $this->cnpj                = $estabelecimento->cnpj;
            $this->im                  = $estabelecimento->im ?? '';
            $this->ie                  = $estabelecimento->ie ?? '';
            $this->regime_tributario   = $estabelecimento->regime_tributario;
            $this->prefeitura          = $estabelecimento->prefeitura;
            $this->municipio_ibge      = $estabelecimento->municipio_ibge ?? '';
            $this->codigo_servico      = $estabelecimento->codigo_servico ?? '';
            $this->descricao_servico   = $estabelecimento->descricao_servico ?? '';
            $this->aliquota_iss        = $estabelecimento->aliquota_iss;
            $this->optante_simples     = $estabelecimento->optante_simples;
            $this->incentivador_cultural = $estabelecimento->incentivador_cultural;
            $this->login_prefeitura    = $estabelecimento->login_prefeitura ?? '';
            $this->email               = $estabelecimento->email ?? '';
            $this->telefone            = $estabelecimento->telefone ?? '';
            $this->site                = $estabelecimento->site ?? '';
            $this->cep                 = $estabelecimento->cep ?? '';
            $this->logradouro          = $estabelecimento->logradouro ?? '';
            $this->numero              = $estabelecimento->numero ?? '';
            $this->complemento         = $estabelecimento->complemento ?? '';
            $this->bairro              = $estabelecimento->bairro ?? '';
            $this->cidade              = $estabelecimento->cidade ?? '';
            $this->uf                  = $estabelecimento->uf ?? '';
            $this->pessoa_id           = $estabelecimento->pessoa_id;
            $this->ativo               = $estabelecimento->ativo;
            $this->observacoes         = $estabelecimento->observacoes ?? '';
            $this->ambiente_nfse       = $estabelecimento->ambiente_nfse ?? 'HOMOLOGACAO';
        }
    }

    public function updatedPrefeitura(string $valor): void
    {
        $ibge = ['SAO_PAULO' => '3550308', 'GUARULHOS' => '3518800'];
        $cidades = ['SAO_PAULO' => 'São Paulo', 'GUARULHOS' => 'Guarulhos'];
        $ufs = ['SAO_PAULO' => 'SP', 'GUARULHOS' => 'SP'];

        if (isset($ibge[$valor])) {
            $this->municipio_ibge = $ibge[$valor];
            if (!$this->cidade) {
                $this->cidade = $cidades[$valor];
                $this->uf     = $ufs[$valor];
            }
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

        $this->logradouro    = $dados['logradouro'] ?? '';
        $this->bairro        = $dados['bairro'] ?? '';
        $this->cidade        = $dados['localidade'] ?? '';
        $this->uf            = $dados['uf'] ?? '';
        $this->municipio_ibge= $dados['ibge'] ?? '';
    }

    public function salvar(): void
    {
        $this->validate();

        $dados = [
            'team_id'              => auth()->user()->currentTeam->id,
            'pessoa_id'            => $this->pessoa_id ?: null,
            'razao_social'         => $this->razao_social,
            'nome_fantasia'        => $this->nome_fantasia ?: null,
            'cnpj'                 => $this->cnpj,
            'im'                   => $this->im ?: null,
            'ie'                   => $this->ie ?: null,
            'regime_tributario'    => $this->regime_tributario,
            'prefeitura'           => $this->prefeitura,
            'municipio_ibge'       => $this->municipio_ibge ?: null,
            'codigo_servico'       => $this->codigo_servico ?: null,
            'descricao_servico'    => $this->descricao_servico ?: null,
            'aliquota_iss'         => $this->aliquota_iss,
            'optante_simples'      => $this->optante_simples,
            'incentivador_cultural'=> $this->incentivador_cultural,
            'login_prefeitura'     => $this->login_prefeitura ?: null,
            'email'                => $this->email ?: null,
            'telefone'             => $this->telefone ?: null,
            'site'                 => $this->site ?: null,
            'cep'                  => $this->cep ?: null,
            'logradouro'           => $this->logradouro ?: null,
            'numero'               => $this->numero ?: null,
            'complemento'          => $this->complemento ?: null,
            'bairro'               => $this->bairro ?: null,
            'cidade'               => $this->cidade ?: null,
            'uf'                   => $this->uf ?: null,
            'ativo'                => $this->ativo,
            'observacoes'          => $this->observacoes ?: null,
            'ambiente_nfse'        => $this->ambiente_nfse,
        ];

        if ($this->alterarSenha && $this->senha_prefeitura) {
            $dados['senha_prefeitura'] = $this->senha_prefeitura;
        }

        if ($this->logo) {
            $dados['logo'] = $this->logo->store('logos', 'public');
        }

        if ($this->certificado_digital) {
            $teamId = auth()->user()->currentTeam->id;
            $dir    = "certificados/{$teamId}";
            Storage::makeDirectory($dir);

            // Remove certificado anterior se existir
            if ($this->estabelecimento && $this->estabelecimento->exists && $this->estabelecimento->certificado_digital_path) {
                Storage::delete($this->estabelecimento->certificado_digital_path);
            }

            $nome   = 'cert_' . time() . '.pfx';
            $caminho = $this->certificado_digital->storeAs($dir, $nome);
            $dados['certificado_digital_path'] = $caminho;
        }

        if ($this->alterarSenhaCertificado && $this->senha_certificado) {
            $dados['senha_certificado'] = Crypt::encryptString($this->senha_certificado);
        }

        if ($this->estabelecimento && $this->estabelecimento->exists) {
            $this->estabelecimento->update($dados);
            session()->flash('sucesso', 'Estabelecimento atualizado com sucesso.');
        } else {
            Estabelecimento::create($dados);
            session()->flash('sucesso', 'Estabelecimento cadastrado com sucesso.');
        }

        $this->redirect(route('estabelecimentos.index'));
    }

    public function render()
    {
        $pessoas = Pessoa::doTime()
            ->where('tipo', 'PJ')
            ->where('ativo', true)
            ->orderBy('nome')
            ->get(['id', 'nome', 'nome_fantasia', 'cnpj']);

        return view('livewire.estabelecimentos.form', compact('pessoas'));
    }
}
