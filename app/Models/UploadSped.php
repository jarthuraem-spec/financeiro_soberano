<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UploadSped extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'uploads_sped';

    protected $fillable = [
        'team_id', 'estabelecimento_id',
        'tipo', 'nome_arquivo_original', 'caminho_arquivo',
        'tamanho_bytes', 'hash_md5', 'extensao',
        'cnpj_arquivo', 'nome_empresa', 'periodo_inicio', 'periodo_fim',
        'versao_leiaute', 'total_linhas', 'cabecalho_json',
        'status', 'mensagem_erro', 'observacoes',
    ];

    protected $casts = [
        'periodo_inicio'  => 'date',
        'periodo_fim'     => 'date',
        'cabecalho_json'  => 'array',
        'total_linhas'    => 'integer',
        'tamanho_bytes'   => 'integer',
    ];

    public static array $labelTipo = [
        'MANAD'          => 'MANAD — Folha de Pagamento',
        'ECD'            => 'ECD — Escrituração Contábil Digital',
        'ECF'            => 'ECF — Escrituração Contábil Fiscal',
        'EFD_ICMS_IPI'   => 'EFD ICMS/IPI',
        'EFD_PIS_COFINS' => 'EFD Contribuições (PIS/COFINS)',
        'EFD_REINF'      => 'EFD-Reinf',
        'ESOCIAL'        => 'eSocial',
        'OUTRO'          => 'Outro',
    ];

    public static array $colorStatus = [
        'AGUARDANDO'  => 'yellow',
        'PROCESSANDO' => 'blue',
        'PROCESSADO'  => 'green',
        'ERRO'        => 'red',
    ];

    public function team()           { return $this->belongsTo(Team::class); }
    public function estabelecimento(){ return $this->belongsTo(Estabelecimento::class); }

    public function scopeDoTime($query)
    {
        return $query->where('team_id', auth()->user()->currentTeam->id);
    }

    public function getTamanhoFormatadoAttribute(): string
    {
        $bytes = $this->tamanho_bytes;
        if ($bytes >= 1048576) return number_format($bytes / 1048576, 2) . ' MB';
        if ($bytes >= 1024)    return number_format($bytes / 1024, 1) . ' KB';
        return $bytes . ' B';
    }

    public function getLabelTipoAttribute(): string
    {
        return self::$labelTipo[$this->tipo] ?? $this->tipo;
    }

    public function getCorStatusAttribute(): string
    {
        return self::$colorStatus[$this->status] ?? 'gray';
    }

    public function getPeriodoFormatadoAttribute(): string
    {
        if (!$this->periodo_inicio) return '—';
        $ini = $this->periodo_inicio->format('d/m/Y');
        $fim = $this->periodo_fim ? $this->periodo_fim->format('d/m/Y') : '?';
        return "{$ini} a {$fim}";
    }
}
