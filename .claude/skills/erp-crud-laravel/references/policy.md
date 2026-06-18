# Template — Policy

```php
<?php

namespace Modules\{Modulo}\Policies;

use App\Models\User;
use Modules\{Modulo}\Models\{Entidade};

class {Entidade}Policy
{
    // Admin com permission de gestão tem acesso total
    public function before(User $user): ?bool
    {
        return $user->can('{modulo}.{entidade}.gerenciar') ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $user->can('{modulo}.{entidade}.visualizar');
    }

    public function view(User $user, {Entidade} $entidade): bool
    {
        return $user->can('{modulo}.{entidade}.visualizar');
    }

    public function create(User $user): bool
    {
        return $user->can('{modulo}.{entidade}.criar');
    }

    public function update(User $user, {Entidade} $entidade): bool
    {
        return $user->can('{modulo}.{entidade}.editar');
    }

    public function delete(User $user, {Entidade} $entidade): bool
    {
        return $user->can('{modulo}.{entidade}.excluir');
    }
}
```

Registrar no `{Modulo}ServiceProvider`:
```php
use Illuminate\Support\Facades\Gate;
Gate::policy({Entidade}::class, {Entidade}Policy::class);
```
