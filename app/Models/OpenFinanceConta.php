<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpenFinanceConta extends Model
{
    protected $table = 'openfinance_contas';

    protected $fillable = [
        'team_id', 'conexao_id', 'conta_bancaria_id',
        'account_id', 'tipo', 'subtipo',
        'nome_titular', 'cpf_cnpj_titular',
        'numero_agencia', 'digito_agencia',
        'numero_conta', 'digito_conta',
        'moeda', 'saldo_disponivel', 'saldo_bloqueado', 'saldo_total',
        'data_saldo', 'ativo',
    ];

    protected $casts = [
        'saldo_disponivel' => 'decimal:2',
        'saldo_bloqueado'  => 'decimal:2',
        'saldo_total'      => 'decimal:2',
        'data_saldo'       => 'datetime',
        'ativo'            => 'boolean',
    ];

    public static array $labelTipo = [
        'CONTA_DEPOSITO_A_VISTA' => 'Conta Corrente',
        'CONTA_POUPANCA'         => 'Poupança',
        'CONTA_PAGAMENTO'        => 'Conta de Pagamento',
        'CONTA_SALARIO'          => 'Conta Salário',
    ];

    // ── Relacionamentos ──────────────────────────────────────────────────────

    public function conexao()   { return $this->belongsTo(OpenFinanceConexao::class, 'conexao_id'); }
    public function transacoes(){ return $this->hasMany(OpenFinanceTransacao::class, 'conta_id'); }
    public function contaBancaria() { return $this->belongsTo(ContaBancaria::class); }

    // ── Scopes ───────────────────────────────────────────────────────────────

    public function scopeDoTime($query)
    {
        return $query->where('openfinance_contas.team_id', auth()->user()->currentTeam->id);
    }

    // ── Acessores ────────────────────────────────────────────────────────────

    public function getLabelTipoAttribute(): string
    {
        return self::$labelTipo[$this->tipo] ?? $this->tipo;
    }

    public function getAgenciaContaAttribute(): string
    {
        $ag  = $this->numero_agencia . ($this->digito_agencia ? '-' . $this->digito_agencia : '');
        $cc  = $this->numero_conta   . ($this->digito_conta   ? '-' . $this->digito_conta   : '');
        return "Ag {$ag} | CC {$cc}";
    }
}
