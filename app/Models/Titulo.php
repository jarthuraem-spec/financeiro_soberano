<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Titulo extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'team_id', 'estabelecimento_id', 'pessoa_id', 'conta_bancaria_id', 'plano_conta_id',
        'tipo', 'numero_documento', 'descricao', 'categoria',
        'valor_original', 'valor_desconto', 'valor_acrescimo', 'valor_pago',
        'data_emissao', 'data_vencimento', 'data_pagamento', 'data_competencia',
        'status', 'parcela_atual', 'total_parcelas', 'grupo_parcelas',
        'observacoes',
    ];

    protected $casts = [
        'valor_original'   => 'decimal:2',
        'valor_desconto'   => 'decimal:2',
        'valor_acrescimo'  => 'decimal:2',
        'valor_pago'       => 'decimal:2',
        'data_emissao'     => 'date',
        'data_vencimento'  => 'date',
        'data_pagamento'   => 'date',
        'data_competencia' => 'date',
    ];

    public static array $labelStatus = [
        'ABERTO'    => 'Aberto',
        'PAGO'      => 'Pago',
        'PARCIAL'   => 'Parcial',
        'VENCIDO'   => 'Vencido',
        'CANCELADO' => 'Cancelado',
    ];

    public static array $colorStatus = [
        'ABERTO'    => 'blue',
        'PAGO'      => 'green',
        'PARCIAL'   => 'yellow',
        'VENCIDO'   => 'red',
        'CANCELADO' => 'gray',
    ];

    // ── Relacionamentos ──────────────────────────────────────────────────────

    public function team()         { return $this->belongsTo(Team::class); }
    public function pessoa()       { return $this->belongsTo(Pessoa::class); }
    public function estabelecimento() { return $this->belongsTo(Estabelecimento::class); }
    public function contaBancaria(){ return $this->belongsTo(ContaBancaria::class); }
    public function planoContas()  { return $this->belongsTo(PlanoContas::class, 'plano_conta_id'); }
    public function pagamentos()   { return $this->hasMany(PagamentoTitulo::class); }

    // ── Scopes ───────────────────────────────────────────────────────────────

    public function scopeDoTime($query)
    {
        return $query->where('team_id', auth()->user()->currentTeam->id);
    }

    public function scopePagar($query)   { return $query->where('tipo', 'PAGAR'); }
    public function scopeReceber($query) { return $query->where('tipo', 'RECEBER'); }
    public function scopeAbertos($query) { return $query->whereIn('status', ['ABERTO', 'PARCIAL', 'VENCIDO']); }

    // ── Acessores ────────────────────────────────────────────────────────────

    public function getValorLiquidoAttribute(): float
    {
        return (float) $this->valor_original - (float) $this->valor_desconto + (float) $this->valor_acrescimo;
    }

    public function getSaldoAttribute(): float
    {
        return $this->valor_liquido - (float) $this->valor_pago;
    }

    public function getEhParceladoAttribute(): bool
    {
        return $this->total_parcelas > 1;
    }

    public function getLabelParcelaAttribute(): string
    {
        return $this->eh_parcelado ? "{$this->parcela_atual}/{$this->total_parcelas}" : '';
    }

    public function getLabelStatusAttribute(): string
    {
        return self::$labelStatus[$this->status] ?? $this->status;
    }

    // ── Método de recalculação de status ─────────────────────────────────────

    public function recalcularStatus(): void
    {
        if ($this->status === 'CANCELADO') {
            return;
        }

        $saldo = $this->saldo;

        if ($saldo <= 0) {
            $this->status = 'PAGO';
        } elseif ((float) $this->valor_pago > 0) {
            $this->status = 'PARCIAL';
        } elseif ($this->data_vencimento->isPast()) {
            $this->status = 'VENCIDO';
        } else {
            $this->status = 'ABERTO';
        }
    }
}
