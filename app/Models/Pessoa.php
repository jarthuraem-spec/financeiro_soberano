<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pessoa extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'team_id', 'tipo', 'nome', 'nome_fantasia',
        'cpf', 'cnpj', 'rg', 'ie', 'im', 'data_nascimento',
        'email', 'telefone', 'celular', 'site',
        'cep', 'logradouro', 'numero', 'complemento',
        'bairro', 'cidade', 'uf', 'ibge',
        'ativo', 'observacoes',
    ];

    protected $casts = [
        'data_nascimento' => 'date',
        'ativo' => 'boolean',
    ];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function scopeDoTime($query)
    {
        return $query->where('team_id', auth()->user()->currentTeam->id);
    }

    public function scopeAtivos($query)
    {
        return $query->where('ativo', true);
    }

    public function getNomeExibicaoAttribute(): string
    {
        return $this->nome_fantasia ?: $this->nome;
    }

    public function getDocumentoAttribute(): string
    {
        return $this->tipo === 'PJ' ? ($this->cnpj ?? '') : ($this->cpf ?? '');
    }
}
