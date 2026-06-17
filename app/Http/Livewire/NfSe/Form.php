<?php

namespace App\Http\Livewire\NfSe;

use App\Models\Estabelecimento;
use App\Models\NfSe;
use App\Models\Pessoa;
use Livewire\Component;

class Form extends Component
{
    public ?NfSe $nfse = null;

    public ?int $estabelecimento_id = null;
    public ?int $pessoa_id = null;

    // RPS
    public string $numero_rps = '';
    public string $serie_rps = '1';
    public string $data_emissao = '';
    public string $data_competencia = '';

    // Serviço
    public string $discriminacao = '';
    public string $item_lista_servico = '';
    public string $codigo_cnae = '';
    public string $codigo_tributacao_municipio = '';
    public int $natureza_operacao = 1;
    public int $exigibilidade_iss = 1;
    public bool $optante_simples_nacional = true;
    public bool $incentivador_cultural = false;

    // Valores
    public string $valor_servico = '';
    public string $valor_deducoes = '0.00';
    public string $aliquota_iss_pct = '3.00'; // % para o usuário
    public bool $iss_retido = false;
    public string $valor_pis = '0.00';
    public string $valor_cofins = '0.00';
    public string $valor_inss = '0.00';
    public string $valor_ir = '0.00';
    public string $valor_csll = '0.00';
    public string $outras_retencoes = '0.00';
    public string $desconto_incondicionado = '0.00';
    public string $desconto_condicionado = '0.00';

    // Calculados
    public string $valor_iss_calc = '0.00';
    public string $valor_liquido_calc = '0.00';

    // Tomador
    public string $tomador_cpf_cnpj = '';
    public string $tomador_tipo = 'PJ';
    public string $tomador_razao_social = '';
    public string $tomador_im = '';
    public string $tomador_email = '';
    public string $tomador_telefone = '';
    public string $tomador_cep = '';
    public string $tomador_logradouro = '';
    public string $tomador_numero = '';
    public string $tomador_complemento = '';
    public string $tomador_bairro = '';
    public string $tomador_cidade = '';
    public string $tomador_uf = 'SP';
    public string $tomador_codigo_municipio = '';

    protected function rules(): array
    {
        return [
            'estabelecimento_id'         => 'required|exists:estabelecimentos,id',
            'pessoa_id'                  => 'nullable|exists:pessoas,id',
            'numero_rps'                 => 'required|integer|min:1',
            'serie_rps'                  => 'required|max:5',
            'data_emissao'               => 'required|date',
            'data_competencia'           => 'required|date',
            'discriminacao'              => 'required|max:2000',
            'item_lista_servico'         => 'required|max:10',
            'natureza_operacao'          => 'required|integer|between:1,6',
            'exigibilidade_iss'          => 'required|integer|between:1,7',
            'valor_servico'              => 'required|numeric|min:0.01',
            'aliquota_iss_pct'           => 'required|numeric|min:0|max:100',
            'tomador_cpf_cnpj'           => 'nullable|max:18',
            'tomador_razao_social'       => 'nullable|max:150',
            'tomador_email'              => 'nullable|email|max:100',
        ];
    }

    protected $validationAttributes = [
        'estabelecimento_id'  => 'estabelecimento',
        'item_lista_servico'  => 'código LC 116',
        'aliquota_iss_pct'    => 'alíquota ISS',
    ];

    public function mount(?NfSe $nfse = null): void
    {
        $this->nfse = $nfse;

        if ($nfse && $nfse->exists) {
            $this->estabelecimento_id         = $nfse->estabelecimento_id;
            $this->pessoa_id                  = $nfse->pessoa_id;
            $this->numero_rps                 = (string) $nfse->numero_rps;
            $this->serie_rps                  = $nfse->serie_rps;
            $this->data_emissao               = $nfse->data_emissao ? $nfse->data_emissao->format('Y-m-d') : '';
            $this->data_competencia           = $nfse->data_competencia ? $nfse->data_competencia->format('Y-m-d') : '';
            $this->discriminacao              = $nfse->discriminacao;
            $this->item_lista_servico         = $nfse->item_lista_servico;
            $this->codigo_cnae                = $nfse->codigo_cnae ?? '';
            $this->codigo_tributacao_municipio= $nfse->codigo_tributacao_municipio ?? '';
            $this->natureza_operacao          = $nfse->natureza_operacao;
            $this->exigibilidade_iss          = $nfse->exigibilidade_iss;
            $this->optante_simples_nacional   = $nfse->optante_simples_nacional;
            $this->incentivador_cultural      = $nfse->incentivador_cultural;
            $this->valor_servico              = number_format($nfse->valor_servico, 2, '.', '');
            $this->valor_deducoes             = number_format($nfse->valor_deducoes, 2, '.', '');
            $this->aliquota_iss_pct           = number_format((float)$nfse->aliquota_iss * 100, 2, '.', '');
            $this->iss_retido                 = $nfse->iss_retido;
            $this->valor_pis                  = number_format($nfse->valor_pis, 2, '.', '');
            $this->valor_cofins               = number_format($nfse->valor_cofins, 2, '.', '');
            $this->valor_inss                 = number_format($nfse->valor_inss, 2, '.', '');
            $this->valor_ir                   = number_format($nfse->valor_ir, 2, '.', '');
            $this->valor_csll                 = number_format($nfse->valor_csll, 2, '.', '');
            $this->outras_retencoes           = number_format($nfse->outras_retencoes, 2, '.', '');
            $this->desconto_incondicionado    = number_format($nfse->desconto_incondicionado, 2, '.', '');
            $this->desconto_condicionado      = number_format($nfse->desconto_condicionado, 2, '.', '');
            $this->tomador_cpf_cnpj           = $nfse->tomador_cpf_cnpj ?? '';
            $this->tomador_tipo               = $nfse->tomador_tipo ?? 'PJ';
            $this->tomador_razao_social       = $nfse->tomador_razao_social ?? '';
            $this->tomador_im                 = $nfse->tomador_im ?? '';
            $this->tomador_email              = $nfse->tomador_email ?? '';
            $this->tomador_telefone           = $nfse->tomador_telefone ?? '';
            $this->tomador_cep                = $nfse->tomador_cep ?? '';
            $this->tomador_logradouro         = $nfse->tomador_logradouro ?? '';
            $this->tomador_numero             = $nfse->tomador_numero ?? '';
            $this->tomador_complemento        = $nfse->tomador_complemento ?? '';
            $this->tomador_bairro             = $nfse->tomador_bairro ?? '';
            $this->tomador_cidade             = $nfse->tomador_cidade ?? '';
            $this->tomador_uf                 = $nfse->tomador_uf ?? 'SP';
            $this->tomador_codigo_municipio   = $nfse->tomador_codigo_municipio ?? '';
            $this->calcular();
        } else {
            $this->data_emissao     = now()->format('Y-m-d');
            $this->data_competencia = now()->format('Y-m-d');
            $this->numero_rps = (string) (NfSe::doTime()->max('numero_rps') + 1 ?: 1);
        }
    }

    public function updatedEstabelecimentoId(): void
    {
        if (!$this->estabelecimento_id) return;
        $est = Estabelecimento::find($this->estabelecimento_id);
        if (!$est) return;

        $this->item_lista_servico  = $est->codigo_servico ?? '';
        $this->aliquota_iss_pct    = number_format((float)$est->aliquota_iss, 2, '.', '');
        $this->optante_simples_nacional = (bool) $est->optante_simples;
        $this->incentivador_cultural    = (bool) $est->incentivador_cultural;

        if ($est->descricao_servico) {
            $this->discriminacao = $est->descricao_servico;
        }
        $this->calcular();
    }

    public function updatedPessoaId(): void
    {
        if (!$this->pessoa_id) return;
        $pessoa = Pessoa::find($this->pessoa_id);
        if (!$pessoa) return;
        $this->tomador_tipo          = $pessoa->tipo;
        $this->tomador_cpf_cnpj     = $pessoa->tipo === 'PJ' ? ($pessoa->cnpj ?? '') : ($pessoa->cpf ?? '');
        $this->tomador_razao_social  = $pessoa->nome;
        $this->tomador_email         = $pessoa->email ?? '';
        $this->tomador_telefone      = $pessoa->telefone ?? '';
        $this->tomador_cep           = $pessoa->cep ?? '';
        $this->tomador_logradouro    = $pessoa->logradouro ?? '';
        $this->tomador_numero        = $pessoa->numero ?? '';
        $this->tomador_complemento   = $pessoa->complemento ?? '';
        $this->tomador_bairro        = $pessoa->bairro ?? '';
        $this->tomador_cidade        = $pessoa->cidade ?? '';
        $this->tomador_uf            = $pessoa->uf ?? 'SP';
    }

    public function calcular(): void
    {
        $servico   = (float) $this->valor_servico;
        $deducoes  = (float) $this->valor_deducoes;
        $aliquota  = (float) $this->aliquota_iss_pct / 100;
        $base      = max(0, $servico - $deducoes - (float)$this->desconto_incondicionado);
        $iss       = round($base * $aliquota, 2);
        $retencoes = (float)$this->valor_pis + (float)$this->valor_cofins
                   + (float)$this->valor_inss + (float)$this->valor_ir
                   + (float)$this->valor_csll + (float)$this->outras_retencoes;
        $issDesc   = $this->iss_retido ? $iss : 0;
        $liquido   = round($servico - $retencoes - $issDesc
                   - (float)$this->desconto_incondicionado - (float)$this->desconto_condicionado, 2);

        $this->valor_iss_calc    = number_format($iss, 2, '.', '');
        $this->valor_liquido_calc= number_format($liquido, 2, '.', '');
    }

    public function buscarTomadorCep(): void
    {
        $cep = preg_replace('/\D/', '', $this->tomador_cep);
        if (strlen($cep) !== 8) return;
        $json = @file_get_contents("https://viacep.com.br/ws/{$cep}/json/");
        if (!$json) return;
        $data = json_decode($json, true);
        if (isset($data['erro'])) return;
        $this->tomador_logradouro = $data['logradouro'] ?? '';
        $this->tomador_bairro     = $data['bairro'] ?? '';
        $this->tomador_cidade     = $data['localidade'] ?? '';
        $this->tomador_uf         = $data['uf'] ?? 'SP';
        $this->tomador_codigo_municipio = $data['ibge'] ?? '';
    }

    public function salvar(): void
    {
        $this->validate();
        $this->calcular();

        $teamId = auth()->user()->currentTeam->id;

        $dados = [
            'team_id'                    => $teamId,
            'estabelecimento_id'         => $this->estabelecimento_id,
            'pessoa_id'                  => $this->pessoa_id ?: null,
            'numero_rps'                 => (int) $this->numero_rps,
            'serie_rps'                  => $this->serie_rps,
            'data_emissao'               => $this->data_emissao,
            'data_competencia'           => $this->data_competencia,
            'discriminacao'              => $this->discriminacao,
            'item_lista_servico'         => $this->item_lista_servico,
            'codigo_cnae'                => $this->codigo_cnae ?: null,
            'codigo_tributacao_municipio'=> $this->codigo_tributacao_municipio ?: null,
            'natureza_operacao'          => $this->natureza_operacao,
            'exigibilidade_iss'          => $this->exigibilidade_iss,
            'optante_simples_nacional'   => $this->optante_simples_nacional,
            'incentivador_cultural'      => $this->incentivador_cultural,
            'valor_servico'              => $this->valor_servico,
            'valor_deducoes'             => $this->valor_deducoes,
            'aliquota_iss'               => (float)$this->aliquota_iss_pct / 100,
            'iss_retido'                 => $this->iss_retido,
            'valor_pis'                  => $this->valor_pis,
            'valor_cofins'               => $this->valor_cofins,
            'valor_inss'                 => $this->valor_inss,
            'valor_ir'                   => $this->valor_ir,
            'valor_csll'                 => $this->valor_csll,
            'outras_retencoes'           => $this->outras_retencoes,
            'desconto_incondicionado'    => $this->desconto_incondicionado,
            'desconto_condicionado'      => $this->desconto_condicionado,
            'valor_iss'                  => $this->valor_iss_calc,
            'valor_liquido'              => $this->valor_liquido_calc,
            'tomador_tipo'               => $this->tomador_tipo ?: null,
            'tomador_cpf_cnpj'           => $this->tomador_cpf_cnpj ?: null,
            'tomador_im'                 => $this->tomador_im ?: null,
            'tomador_razao_social'       => $this->tomador_razao_social ?: null,
            'tomador_email'              => $this->tomador_email ?: null,
            'tomador_telefone'           => $this->tomador_telefone ?: null,
            'tomador_cep'                => $this->tomador_cep ?: null,
            'tomador_logradouro'         => $this->tomador_logradouro ?: null,
            'tomador_numero'             => $this->tomador_numero ?: null,
            'tomador_complemento'        => $this->tomador_complemento ?: null,
            'tomador_bairro'             => $this->tomador_bairro ?: null,
            'tomador_cidade'             => $this->tomador_cidade ?: null,
            'tomador_uf'                 => $this->tomador_uf ?: null,
            'tomador_codigo_municipio'   => $this->tomador_codigo_municipio ?: null,
        ];

        if ($this->nfse && $this->nfse->exists) {
            $this->nfse->update($dados);
            session()->flash('sucesso', 'NFS-e atualizada.');
        } else {
            NfSe::create($dados);
            session()->flash('sucesso', 'NFS-e criada. Revise e transmita para a prefeitura.');
        }

        $this->redirect(route('nfse.index'));
    }

    public function render()
    {
        $estabelecimentos = Estabelecimento::doTime()->ativos()->orderBy('razao_social')->get();
        $pessoas          = Pessoa::doTime()->ativos()->orderBy('nome')->get(['id','nome','tipo','cpf','cnpj']);

        return view('livewire.nf-se.form', compact('estabelecimentos', 'pessoas'));
    }
}
