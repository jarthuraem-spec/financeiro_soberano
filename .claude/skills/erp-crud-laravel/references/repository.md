# Template — Repository

```php
<?php

namespace Modules\{Modulo}\Repositories;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Modules\{Modulo}\Models\{Entidade};

class {Entidade}Repository
{
    // Listagem paginada com filtros
    public function listarPorFiltros(array $filtros = []): LengthAwarePaginator
    {
        $query = {Entidade}::query();

        // Busca por texto
        if (! empty($filtros['busca'])) {
            $query->where(function ($q) use ($filtros) {
                $q->where('{campo_busca}', 'ilike', "%{$filtros['busca']}%")
                  ->orWhere('{outro_campo}', 'ilike', "%{$filtros['busca']}%");
            });
        }

        // Filtro por status
        if (! empty($filtros['status'])) {
            $query->where('status', $filtros['status']);
        }

        // Ordenação
        $campo     = $filtros['ordem'] ?? '{campo_default}';
        $direcao   = $filtros['direcao'] ?? 'asc';
        $query->orderBy($campo, $direcao);

        return $query->paginate($filtros['por_pagina'] ?? 20)
                     ->withQueryString();
    }

    public function criar(array $dados): {Entidade}
    {
        return {Entidade}::create($dados);
    }

    public function atualizar({Entidade} $entidade, array $dados): {Entidade}
    {
        $entidade->update($dados);
        return $entidade->fresh();
    }

    public function deletar({Entidade} $entidade): void
    {
        $entidade->delete();  // soft delete
    }
}
```

## Regras de Repository

- Responsabilidade única: acesso a dados — sem regra de negócio
- Sempre retornar paginado no `listarPorFiltros()` — nunca `get()` sem limite
- Busca textual: usar `ilike` no PostgreSQL (case-insensitive)
- `fresh()` após update para retornar dados atualizados do banco
- Soft delete: `delete()` já usa soft delete se o model tem a trait
