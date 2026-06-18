# Template — Testes Pest

## Teste Unitário — Service

```php
<?php

// tests/Unit/{Modulo}/{Entidade}ServiceTest.php

use Modules\{Modulo}\Models\{Entidade};
use Modules\{Modulo}\Repositories\{Entidade}Repository;
use Modules\{Modulo}\Services\{Entidade}Service;

// Teste de regra de negócio
it('lança exceção quando {regra_de_negocio}', function () {
    $repository = mock({Entidade}Repository::class);

    $service = new {Entidade}Service($repository);

    expect(fn() => $service->criar([
        '{campo}' => '{valor_invalido}',
    ]))->toThrow(\DomainException::class, '{mensagem_esperada}');
});

// Teste de criação bem-sucedida
it('cria {entidade} com dados válidos', function () {
    $dadosValidos = [
        '{campo1}' => '{valor1}',
        '{campo2}' => '{valor2}',
    ];

    $entidadeMock = mock({Entidade}::class);

    $repository = mock({Entidade}Repository::class)
        ->expect(criar: fn($dados) => $entidadeMock);

    $service  = new {Entidade}Service($repository);
    $resultado = $service->criar($dadosValidos);

    expect($resultado)->toBe($entidadeMock);
});

// Teste de deleção com dependência
it('não permite excluir {entidade} com {dependencia} vinculados', function () {
    $entidade = mock({Entidade}::class);
    // configurar relacionamento retornando true para exists()

    $service = new {Entidade}Service(
        mock({Entidade}Repository::class)
    );

    expect(fn() => $service->deletar($entidade))
        ->toThrow(\DomainException::class);
});
```

---

## Teste Feature — Controller

```php
<?php

// tests/Feature/{Modulo}/{Entidade}Test.php

use App\Models\User;
use Modules\{Modulo}\Models\{Entidade};
use Spatie\Permission\Models\Role;

beforeEach(function () {
    // Usuário com permissão
    $this->admin = User::factory()->create();
    $this->admin->assignRole('admin');

    // Usuário sem permissão
    $this->comum = User::factory()->create();
});

// Acesso negado
it('nega acesso à listagem para usuário sem permissão', function () {
    actingAs($this->comum)
        ->get(route('{modulo}.{entidade}s.index'))
        ->assertStatus(403);
});

// Listagem
it('admin consegue listar {entidade}s', function () {
    {Entidade}::factory(3)->create();

    actingAs($this->admin)
        ->get(route('{modulo}.{entidade}s.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('{Modulo}/{Entidade}s/Index')
            ->has('registros.data', 3)
        );
});

// Criação
it('admin consegue criar {entidade} com dados válidos', function () {
    actingAs($this->admin)
        ->post(route('{modulo}.{entidade}s.store'), [
            '{campo1}' => '{valor_valido}',
            '{campo2}' => '{valor_valido}',
        ])
        ->assertRedirect(route('{modulo}.{entidade}s.index'));

    expect({Entidade}::where('{campo1}', '{valor_valido}')->exists())->toBeTrue();
});

// Validação
it('retorna erro de validação para dados inválidos', function () {
    actingAs($this->admin)
        ->post(route('{modulo}.{entidade}s.store'), [
            '{campo_obrigatorio}' => '',  // campo obrigatório vazio
        ])
        ->assertSessionHasErrors(['{campo_obrigatorio}']);
});

// Soft delete
it('soft deleta {entidade} ao excluir', function () {
    $entidade = {Entidade}::factory()->create();

    actingAs($this->admin)
        ->delete(route('{modulo}.{entidade}s.destroy', $entidade))
        ->assertRedirect(route('{modulo}.{entidade}s.index'));

    expect({Entidade}::find($entidade->id))->toBeNull();
    expect({Entidade}::withTrashed()->find($entidade->id))->not->toBeNull();
});
```

## Regras de Testes

- Um teste por comportamento — nomes descritivos em português
- Testes unitários: mockar dependências, testar só a lógica do Service
- Testes feature: banco real (SQLite em memória ou PostgreSQL de teste)
- `beforeEach` para setup comum — evitar repetição
- Testar sempre o caminho feliz E os casos de erro
- Soft delete: verificar com `withTrashed()` que o registro ainda existe
