# Template — Controller

```php
<?php

namespace Modules\{Modulo}\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Modules\{Modulo}\Http\Requests\Store{Entidade}Request;
use Modules\{Modulo}\Http\Requests\Update{Entidade}Request;
use Modules\{Modulo}\Models\{Entidade};
use Modules\{Modulo}\Repositories\{Entidade}Repository;
use Modules\{Modulo}\Services\{Entidade}Service;

class {Entidade}Controller extends Controller
{
    public function __construct(
        private {Entidade}Service    $service,
        private {Entidade}Repository $repository,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', {Entidade}::class);

        $filtros   = request()->only(['busca', 'status', 'ordem', 'direcao']);
        $registros = $this->repository->listarPorFiltros($filtros);

        return Inertia::render('{Modulo}/{Entidade}s/Index', [
            'registros' => $registros,
            'filtros'   => $filtros,
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', {Entidade}::class);

        return Inertia::render('{Modulo}/{Entidade}s/Form', [
            'registro' => null,
            // props adicionais para selects/dropdowns
        ]);
    }

    public function store(Store{Entidade}Request $request): RedirectResponse
    {
        $this->authorize('create', {Entidade}::class);

        try {
            $this->service->criar($request->validated());
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('{modulo}.{entidade}s.index')
                         ->with('success', '{Entidade} criado com sucesso.');
    }

    public function edit({Entidade} $entidade): Response
    {
        $this->authorize('update', $entidade);

        return Inertia::render('{Modulo}/{Entidade}s/Form', [
            'registro' => $entidade,
        ]);
    }

    public function update(Update{Entidade}Request $request, {Entidade} $entidade): RedirectResponse
    {
        $this->authorize('update', $entidade);

        try {
            $this->service->atualizar($entidade, $request->validated());
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('{modulo}.{entidade}s.index')
                         ->with('success', '{Entidade} atualizado com sucesso.');
    }

    public function destroy({Entidade} $entidade): RedirectResponse
    {
        $this->authorize('delete', $entidade);

        try {
            $this->service->deletar($entidade);
        } catch (\DomainException $e) {
            return redirect()->route('{modulo}.{entidade}s.index')
                             ->with('error', $e->getMessage());
        }

        return redirect()->route('{modulo}.{entidade}s.index')
                         ->with('success', '{Entidade} removido com sucesso.');
    }
}
```

## Regras de Controller

- **Thin** — só recebe, delega ao Service/Repository, responde
- Nunca colocar regra de negócio no controller
- `authorize()` em todo método — nunca confiar só no middleware de rota
- Capturar `DomainException` do Service e converter em flash de erro
- Sempre usar `$request->validated()` — nunca `$request->all()`

---

# Template — Rotas

```php
// Em Modules/{Modulo}/routes/web.php

Route::middleware(['auth', 'permission:{modulo}.{entidade}s.visualizar'])
     ->prefix('{modulo}')
     ->name('{modulo}.')
     ->group(function () {

         Route::resource('{entidade}s', {Entidade}Controller::class)
              ->except(['show'])
              ->middleware([
                  'store'   => 'permission:{modulo}.{entidade}s.criar',
                  'update'  => 'permission:{modulo}.{entidade}s.editar',
                  'destroy' => 'permission:{modulo}.{entidade}s.excluir',
              ]);
     });
```

## Regras de Rotas

- Prefixo = nome do módulo em kebab-case
- `except(['show'])` — detalhe geralmente abre em modal no ERP
- Middleware de permission granular por método (store/update/destroy)
- Nunca expor rotas sem `auth`
