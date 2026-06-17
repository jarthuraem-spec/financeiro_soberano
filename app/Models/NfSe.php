<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class NfSe extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'nfse';

    protected $fillable = [
        'team_id', 'estabelecimento_id', 'pessoa_id',
        'numero_rps', 'serie_rps', 'tipo_rps', 'data_emissao', 'data_competencia',
        'discriminacao', 'item_lista_servico', 'codigo_cnae',
        'codigo_tributacao_municipio', 'codigo_municipio_prestacao',
        'exigibilidade_iss', 'natureza_operacao',
        'optante_simples_nacional', 'incentivador_cultural',
        'valor_servico', 'valor_deducoes', 'valor_pis', 'valor_cofins',
        'valor_inss', 'valor_ir', 'valor_csll', 'outras_retencoes',
        'desconto_incondicionado', 'desconto_condicionado',
        'aliquota_iss', 'iss_retido', 'valor_iss', 'valor_liquido',
        'tomador_tipo', 'tomador_cpf_cnpj', 'tomador_im', 'tomador_razao_social',
        'tomador_email', 'tomador_telefone',
        'tomador_logradouro', 'tomador_numero', 'tomador_complemento',
        'tomador_bairro', 'tomador_cidade', 'tomador_uf', 'tomador_cep',
        'tomador_codigo_municipio',
        'status', 'numero_nfse', 'codigo_verificacao',
        'numero_lote', 'protocolo', 'motivo_cancelamento',
        'xml_rps', 'xml_retorno', 'mensagem_retorno',
    ];

    protected $casts = [
        'data_emissao'            => 'date',
        'data_competencia'        => 'date',
        'valor_servico'           => 'decimal:2',
        'valor_deducoes'          => 'decimal:2',
        'valor_pis'               => 'decimal:2',
        'valor_cofins'            => 'decimal:2',
        'valor_inss'              => 'decimal:2',
        'valor_ir'                => 'decimal:2',
        'valor_csll'              => 'decimal:2',
        'outras_retencoes'        => 'decimal:2',
        'desconto_incondicionado' => 'decimal:2',
        'desconto_condicionado'   => 'decimal:2',
        'aliquota_iss'            => 'decimal:4',
        'valor_iss'               => 'decimal:2',
        'valor_liquido'           => 'decimal:2',
        'iss_retido'              => 'boolean',
        'optante_simples_nacional'=> 'boolean',
        'incentivador_cultural'   => 'boolean',
    ];

    public static array $labelStatus = [
        'RASCUNHO'  => 'Rascunho',
        'ENVIANDO'  => 'Enviando',
        'AUTORIZADA'=> 'Autorizada',
        'CANCELADA' => 'Cancelada',
        'ERRO'      => 'Erro',
        'REJEITADA' => 'Rejeitada',
    ];

    public static array $colorStatus = [
        'RASCUNHO'  => 'gray',
        'ENVIANDO'  => 'blue',
        'AUTORIZADA'=> 'green',
        'CANCELADA' => 'red',
        'ERRO'      => 'red',
        'REJEITADA' => 'orange',
    ];

    public static array $naturezaOperacao = [
        1 => 'Tributação no município',
        2 => 'Tributação fora do município',
        3 => 'Isenta de ISS',
        4 => 'Imune',
        5 => 'Exigibilidade suspensa (decisão judicial)',
        6 => 'Exigibilidade suspensa (procedimento administrativo)',
    ];

    public static array $exigibilidadeIss = [
        1 => 'Exigível',
        2 => 'Não incidência',
        3 => 'Isenção',
        4 => 'Exportação',
        5 => 'Imunidade',
        6 => 'Exig. Suspensa (Judicial)',
        7 => 'Exig. Suspensa (Administrativo)',
    ];

    // ── Relacionamentos ──────────────────────────────────────────────────────

    public function team()           { return $this->belongsTo(Team::class); }
    public function estabelecimento(){ return $this->belongsTo(Estabelecimento::class); }
    public function pessoa()         { return $this->belongsTo(Pessoa::class); }

    // ── Scopes ───────────────────────────────────────────────────────────────

    public function scopeDoTime($query)
    {
        return $query->where('team_id', auth()->user()->currentTeam->id);
    }

    // ── Acessores ────────────────────────────────────────────────────────────

    public function getLabelStatusAttribute(): string
    {
        return self::$labelStatus[$this->status] ?? $this->status;
    }

    public function getCorStatusAttribute(): string
    {
        return self::$colorStatus[$this->status] ?? 'gray';
    }

    public function getAliquotaPercentAttribute(): float
    {
        return (float) $this->aliquota_iss * 100;
    }

    public function getIdentificacaoAttribute(): string
    {
        if ($this->numero_nfse) {
            return "NFS-e {$this->numero_nfse}";
        }
        return "RPS {$this->numero_rps}/{$this->serie_rps}";
    }

    // Recalcula ISS e líquido
    public function calcularValores(): void
    {
        $base          = (float)$this->valor_servico - (float)$this->valor_deducoes
                       - (float)$this->desconto_incondicionado;
        $this->valor_iss    = round($base * (float)$this->aliquota_iss, 2);
        $retencoes          = (float)$this->valor_pis + (float)$this->valor_cofins
                            + (float)$this->valor_inss + (float)$this->valor_ir
                            + (float)$this->valor_csll + (float)$this->outras_retencoes;
        $issDescontar       = $this->iss_retido ? $this->valor_iss : 0;
        $this->valor_liquido = round(
            (float)$this->valor_servico - $retencoes - $issDescontar
            - (float)$this->desconto_incondicionado - (float)$this->desconto_condicionado,
            2
        );
    }
}
