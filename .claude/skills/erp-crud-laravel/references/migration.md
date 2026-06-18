# Template — Migration

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('{prefixo_modulo}_{tabela}', function (Blueprint $table) {
            $table->id();

            // FKs — sempre com constrained() e ação no delete
            $table->foreignId('{entidade_pai}_id')
                  ->constrained('{tabela_pai}')
                  ->restrictOnDelete();  // ou cascadeOnDelete() conforme regra

            // Campos obrigatórios
            $table->string('{campo}', {tamanho});

            // Campos opcionais
            $table->string('{campo}')->nullable();

            // Campos monetários — sempre decimal, nunca float
            $table->decimal('{campo}_valor', 15, 2)->default(0);

            // Campos de status — enum ou string com cast
            $table->string('status', 30)->default('{valor_inicial}');

            // Soft delete obrigatório
            $table->softDeletes();
            $table->timestamps();

            // Índices — sempre indexar campos de busca e FKs
            $table->index(['{campo_busca}']);
            $table->index(['{fk}_id', 'status']);  // índice composto comum
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('{prefixo_modulo}_{tabela}');
    }
};
```

## Regras de migration

- Prefixo da tabela = nome do módulo em snake_case: `cadastro_`, `financeiro_`, `vendas_`
- Valores monetários: sempre `decimal(15, 2)` — nunca `float` ou `double`
- Enums: evitar `enum()` do MySQL — usar `string` com validação no FormRequest
- Índices: criar em todo campo usado em `WHERE`, `ORDER BY` ou FK
- `softDeletes()`: obrigatório em toda entidade de negócio
- Migrations são imutáveis — nunca editar migration existente, sempre criar nova
