<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpenFinanceTransacao extends Model
{
    protected $table = 'openfinance_transacoes';

    protected $fillable = [
        'team_id', 'conta_id', 'titulo_id',
        'transaction_id', 'tipo', 'valor',
        'descricao', 'nome_contraparte', 'cpf_cnpj_contraparte',
        'tipo_operacao', 'numero_documento',
        'data_transacao', 'data_lancamento',
        'status_transacao', 'importada',
    ];

    protected $casts = [
        'valor'          => 'decimal:2',
        'data_transacao' => 'date',
        'data_lancamento'=> 'date',
        'importada'      => 'boolean',
    ];

    // ── Relacionamentos ──────────────────────────────────────────────────────

    public function conta()  { return $this->belongsTo(OpenFinanceConta::class, 'conta_id'); }
    public function titulo() { return $this->belongsTo(Titulo::class); }

    // ── Scopes ───────────────────────────────────────────────────────────────

    public function scopeDoTime($query)
    {
        return $query->where('openfinance_transacoes.team_id', auth()->user()->currentTeam->id);
    }

    // ── Acessores ────────────────────────────────────────────────────────────

    public function getCorTipoAttribute(): string
    {
        return $this->tipo === 'CREDITO' ? 'green' : 'red';
    }

    public function getSignalValorAttribute(): string
    {
        return ($this->tipo === 'CREDITO' ? '+' : '-') . 'R$ ' . number_format($this->valor, 2, ',', '.');
    }
}
