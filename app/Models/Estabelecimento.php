<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Crypt;

class Estabelecimento extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'team_id', 'pessoa_id',
        'razao_social', 'nome_fantasia', 'cnpj', 'im', 'ie',
        'regime_tributario', 'prefeitura', 'municipio_ibge',
        'codigo_servico', 'descricao_servico', 'aliquota_iss',
        'optante_simples', 'incentivador_cultural',
        'login_prefeitura', 'senha_prefeitura',
        'email', 'telefone', 'site',
        'cep', 'logradouro', 'numero', 'complemento', 'bairro', 'cidade', 'uf',
        'logo', 'ativo', 'observacoes',
    ];

    protected $casts = [
        'aliquota_iss'         => 'decimal:2',
        'optante_simples'      => 'boolean',
        'incentivador_cultural'=> 'boolean',
        'ativo'                => 'boolean',
    ];

    protected $hidden = ['senha_prefeitura'];

    public static array $labelRegime = [
        'SIMPLES_NACIONAL' => 'Simples Nacional',
        'MEI'              => 'MEI',
        'LUCRO_PRESUMIDO'  => 'Lucro Presumido',
        'LUCRO_REAL'       => 'Lucro Real',
    ];

    public static array $labelPrefeitura = [
        'SAO_PAULO' => 'São Paulo',
        'GUARULHOS' => 'Guarulhos',
        'OUTRA'     => 'Outra',
    ];

    // ── Relacionamentos ──────────────────────────────────────────────────────

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function pessoa()
    {
        return $this->belongsTo(Pessoa::class);
    }

    // ── Scopes ───────────────────────────────────────────────────────────────

    public function scopeDoTime($query)
    {
        return $query->where('team_id', auth()->user()->currentTeam->id);
    }

    public function scopeAtivos($query)
    {
        return $query->where('ativo', true);
    }

    // ── Acessores / Mutadores ────────────────────────────────────────────────

    public function getNomeExibicaoAttribute(): string
    {
        return $this->nome_fantasia ?: $this->razao_social;
    }

    public function getLabelRegimeAttribute(): string
    {
        return self::$labelRegime[$this->regime_tributario] ?? $this->regime_tributario;
    }

    public function getLabelPrefeituraAttribute(): string
    {
        return self::$labelPrefeitura[$this->prefeitura] ?? $this->prefeitura;
    }

    public function setSenhaPrefeituraAttribute(?string $valor): void
    {
        $this->attributes['senha_prefeitura'] = $valor ? Crypt::encryptString($valor) : null;
    }

    public function getSenhaPrefeituraAttribute(?string $valor): ?string
    {
        if (!$valor) {
            return null;
        }
        try {
            return Crypt::decryptString($valor);
        } catch (\Exception $e) {
            return null;
        }
    }
}
