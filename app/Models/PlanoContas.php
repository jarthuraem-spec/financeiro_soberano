<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PlanoContas extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'plano_contas';

    protected $fillable = [
        'team_id', 'parent_id', 'codigo', 'nome',
        'tipo', 'natureza', 'nivel', 'aceita_lancamento', 'ativo',
    ];

    protected $casts = [
        'aceita_lancamento' => 'boolean',
        'ativo'             => 'boolean',
        'nivel'             => 'integer',
    ];

    // Natureza padrão por tipo
    public static array $naturezaPorTipo = [
        'ATIVO'      => 'DEVEDORA',
        'DESPESA'    => 'DEVEDORA',
        'CUSTO'      => 'DEVEDORA',
        'PASSIVO'    => 'CREDORA',
        'PATRIMONIO' => 'CREDORA',
        'RECEITA'    => 'CREDORA',
    ];

    public static array $labelTipo = [
        'ATIVO'      => 'Ativo',
        'PASSIVO'    => 'Passivo',
        'PATRIMONIO' => 'Patrimônio Líquido',
        'RECEITA'    => 'Receita',
        'DESPESA'    => 'Despesa',
        'CUSTO'      => 'Custo',
    ];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function parent()
    {
        return $this->belongsTo(PlanoContas::class, 'parent_id');
    }

    public function filhos()
    {
        return $this->hasMany(PlanoContas::class, 'parent_id')->orderBy('codigo');
    }

    public function scopeDoTime($query)
    {
        return $query->where('team_id', auth()->user()->currentTeam->id);
    }

    public function scopeRaizes($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeAceita($query)
    {
        return $query->where('aceita_lancamento', true)->where('ativo', true);
    }

    public function temFilhos(): bool
    {
        return $this->filhos()->exists();
    }

    public function getLabelTipoAttribute(): string
    {
        return self::$labelTipo[$this->tipo] ?? $this->tipo;
    }
}
