<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContaBancaria extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'contas_bancarias';

    protected $fillable = [
        'team_id', 'estabelecimento_id',
        'codigo_banco', 'nome_banco', 'nome_conta',
        'agencia', 'agencia_digito', 'conta', 'conta_digito', 'tipo_conta',
        'nome_titular', 'cpf_cnpj_titular',
        'saldo_inicial', 'data_saldo_inicial',
        'pix_chave', 'pix_tipo',
        'convenio', 'carteira', 'variacao_carteira',
        'ativo', 'observacoes',
    ];

    protected $casts = [
        'saldo_inicial'      => 'decimal:2',
        'data_saldo_inicial' => 'date',
        'ativo'              => 'boolean',
    ];

    // Lista dos principais bancos brasileiros
    public static array $bancos = [
        '001' => 'Banco do Brasil',
        '003' => 'Banco da Amazônia',
        '004' => 'Banco do Nordeste',
        '033' => 'Santander',
        '036' => 'Bradesco BBI',
        '041' => 'Banrisul',
        '069' => 'Crefisa',
        '077' => 'Banco Inter',
        '084' => 'Unicred',
        '104' => 'Caixa Econômica Federal',
        '107' => 'Banco BOCOM BBM',
        '121' => 'Banco Agibank',
        '133' => 'Cresol',
        '136' => 'Unicred do Brasil',
        '208' => 'BTG Pactual',
        '212' => 'Banco Original',
        '218' => 'Banco BS2',
        '237' => 'Bradesco',
        '243' => 'Banco Master',
        '260' => 'Nu Pagamentos (Nubank)',
        '290' => 'PagBank',
        '301' => 'Dock',
        '318' => 'BMG',
        '320' => 'China Construction Bank',
        '336' => 'C6 Bank',
        '341' => 'Itaú Unibanco',
        '348' => 'XP Investimentos',
        '364' => 'Efí (Gerencianet)',
        '380' => 'PicPay',
        '389' => 'Banco Mercantil do Brasil',
        '399' => 'Kirton Bank',
        '422' => 'Banco Safra',
        '456' => 'Banco MUFG Brasil',
        '473' => 'Banco Caixa Geral',
        '505' => 'Credit Suisse',
        '600' => 'Banco Luso Brasileiro',
        '604' => 'Banco Industrial do Brasil',
        '611' => 'Banco Paulista',
        '623' => 'Banco Pan',
        '633' => 'Banco Rendimento',
        '637' => 'Banco Sofisa',
        '643' => 'Banco Pine',
        '652' => 'Itaú Unibanco Holding',
        '654' => 'Banco A.J. Renner',
        '655' => 'Votorantim',
        '707' => 'Banco Daycoval',
        '720' => 'Banco RNX',
        '735' => 'Banco Neon',
        '739' => 'Banco Cetelem',
        '741' => 'Banco Ribeirão Preto',
        '743' => 'Banco Semear',
        '745' => 'Citibank',
        '746' => 'Banco Modal',
        '747' => 'Banco Rabobank',
        '748' => 'Sicredi',
        '752' => 'BNP Paribas',
        '755' => 'Bank of America',
        '756' => 'Sicoob',
        '757' => 'Banco KEB Hana',
        'OUT' => 'Outro',
    ];

    public static array $labelTipoConta = [
        'CORRENTE'    => 'Conta Corrente',
        'POUPANCA'    => 'Poupança',
        'PAGAMENTO'   => 'Conta Pagamento',
        'INVESTIMENTO'=> 'Investimento',
    ];

    public static array $labelPixTipo = [
        'CPF'       => 'CPF',
        'CNPJ'      => 'CNPJ',
        'EMAIL'     => 'E-mail',
        'TELEFONE'  => 'Telefone',
        'ALEATORIA' => 'Chave Aleatória',
    ];

    // ── Relacionamentos ──────────────────────────────────────────────────────

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function estabelecimento()
    {
        return $this->belongsTo(Estabelecimento::class);
    }

    // ── Scopes ───────────────────────────────────────────────────────────────

    public function scopeDoTime($query)
    {
        return $query->where('team_id', auth()->user()->currentTeam->id);
    }

    public function scopeAtivas($query)
    {
        return $query->where('ativo', true);
    }

    // ── Acessores ────────────────────────────────────────────────────────────

    public function getAgenciaFormatadaAttribute(): string
    {
        return $this->agencia_digito
            ? "{$this->agencia}-{$this->agencia_digito}"
            : $this->agencia;
    }

    public function getContaFormatadaAttribute(): string
    {
        return $this->conta_digito
            ? "{$this->conta}-{$this->conta_digito}"
            : $this->conta;
    }

    public function getLabelTipoContaAttribute(): string
    {
        return self::$labelTipoConta[$this->tipo_conta] ?? $this->tipo_conta;
    }

    public function getLabelPixTipoAttribute(): string
    {
        return $this->pix_tipo ? (self::$labelPixTipo[$this->pix_tipo] ?? $this->pix_tipo) : '';
    }
}
