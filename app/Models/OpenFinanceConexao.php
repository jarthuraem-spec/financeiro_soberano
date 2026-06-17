<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Crypt;

class OpenFinanceConexao extends Model
{
    use SoftDeletes;

    protected $table = 'openfinance_conexoes';

    protected $fillable = [
        'team_id', 'estabelecimento_id',
        'codigo_banco', 'nome_banco', 'logo_url', 'ambiente',
        'consent_id', 'access_token', 'refresh_token', 'token_expires_at',
        'status', 'error_message', 'ultima_sincronizacao',
    ];

    protected $casts = [
        'token_expires_at'     => 'datetime',
        'ultima_sincronizacao' => 'datetime',
    ];

    // Bancos participantes do Open Finance Brasil (principais)
    public static array $bancos = [
        '001' => ['nome' => 'Banco do Brasil',         'cor' => 'yellow'],
        '033' => ['nome' => 'Santander',                'cor' => 'red'],
        '077' => ['nome' => 'Banco Inter',              'cor' => 'orange'],
        '104' => ['nome' => 'Caixa Econômica Federal', 'cor' => 'blue'],
        '208' => ['nome' => 'BTG Pactual',              'cor' => 'indigo'],
        '237' => ['nome' => 'Bradesco',                 'cor' => 'red'],
        '260' => ['nome' => 'Nubank',                   'cor' => 'purple'],
        '336' => ['nome' => 'C6 Bank',                  'cor' => 'gray'],
        '341' => ['nome' => 'Itaú Unibanco',            'cor' => 'orange'],
        '422' => ['nome' => 'Safra',                    'cor' => 'blue'],
        '748' => ['nome' => 'Sicredi',                  'cor' => 'green'],
        '756' => ['nome' => 'Sicoob',                   'cor' => 'blue'],
    ];

    public static array $labelStatus = [
        'PENDENTE'  => 'Pendente',
        'AUTORIZADA'=> 'Autorizada',
        'EXPIRADA'  => 'Expirada',
        'REVOGADA'  => 'Revogada',
        'ERRO'      => 'Erro',
    ];

    public static array $colorStatus = [
        'PENDENTE'  => 'yellow',
        'AUTORIZADA'=> 'green',
        'EXPIRADA'  => 'gray',
        'REVOGADA'  => 'red',
        'ERRO'      => 'red',
    ];

    // ── Relacionamentos ──────────────────────────────────────────────────────

    public function contas()
    {
        return $this->hasMany(OpenFinanceConta::class, 'conexao_id');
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

    // ── Acessores ────────────────────────────────────────────────────────────

    public function getLabelStatusAttribute(): string
    {
        return self::$labelStatus[$this->status] ?? $this->status;
    }

    public function getCorStatusAttribute(): string
    {
        return self::$colorStatus[$this->status] ?? 'gray';
    }

    public function getTokenExpiradoAttribute(): bool
    {
        if (!$this->token_expires_at) return false;
        return $this->token_expires_at->isPast();
    }

    public function getAccessTokenDecryptadoAttribute(): ?string
    {
        if (!$this->access_token) return null;
        try {
            return Crypt::decryptString($this->access_token);
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function getRefreshTokenDecryptadoAttribute(): ?string
    {
        if (!$this->refresh_token) return null;
        try {
            return Crypt::decryptString($this->refresh_token);
        } catch (\Throwable $e) {
            return null;
        }
    }

    // ── Mutadores ────────────────────────────────────────────────────────────

    public function setAccessTokenAttribute(?string $value): void
    {
        $this->attributes['access_token'] = $value ? Crypt::encryptString($value) : null;
    }

    public function setRefreshTokenAttribute(?string $value): void
    {
        $this->attributes['refresh_token'] = $value ? Crypt::encryptString($value) : null;
    }
}
