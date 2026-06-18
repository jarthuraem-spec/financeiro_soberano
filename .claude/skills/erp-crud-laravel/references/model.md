# Template — Model

```php
<?php

namespace Modules\{Modulo}\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class {Entidade} extends Model
{
    use SoftDeletes, LogsActivity;

    protected $table = '{prefixo}_{tabela}';

    protected $fillable = [
        '{campo1}',
        '{campo2}',
        '{fk}_id',
    ];

    protected $casts = [
        '{campo_bool}'    => 'boolean',
        '{campo_decimal}' => 'decimal:2',
        '{campo_date}'    => 'date',
        '{campo_json}'    => 'array',
    ];

    // ── Auditoria ─────────────────────────────────────────────────────────────
    protected static $recordEvents = ['created', 'updated', 'deleted'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['{campo1}', '{campo2}', 'status'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // ── Relacionamentos ───────────────────────────────────────────────────────
    public function {entidadePai}(): BelongsTo
    {
        return $this->belongsTo({EntidadePai}::class);
    }

    public function {entidadesFilho}(): HasMany
    {
        return $this->hasMany({EntidadeFilho}::class);
    }

    // ── Scopes ────────────────────────────────────────────────────────────────
    public function scopeAtivo(Builder $query): Builder
    {
        return $query->where('ativo', true);
    }

    public function scopePorStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }
}
```

## Regras de Model

- Sempre declarar `$table` explicitamente com o prefixo do módulo
- `$fillable` obrigatório — nunca usar `$guarded = []`
- Campos sensíveis (senha, token) em `$hidden`
- `LogsActivity` em toda entidade de negócio relevante
- Regras de negócio nunca ficam no Model — ficam no Service
- Accessors e Mutators apenas para transformações de formato, não de negócio
