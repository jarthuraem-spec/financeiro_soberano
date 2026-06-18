# Template — Service

```php
<?php

namespace Modules\{Modulo}\Services;

use Modules\{Modulo}\Models\{Entidade};
use Modules\{Modulo}\Repositories\{Entidade}Repository;

class {Entidade}Service
{
    public function __construct(
        private {Entidade}Repository $repository,
        // Injetar outros services se necessário
    ) {}

    public function criar(array $dados): {Entidade}
    {
        // 1. Aplicar regras de negócio antes de persistir
        $this->validarRegrasDeNegocio($dados);

        // 2. Transformar dados se necessário
        // ex: calcular campo derivado, formatar valor

        // 3. Persistir
        $entidade = $this->repository->criar($dados);

        // 4. Disparar Jobs assíncronos se necessário
        // EnviarEmailJob::dispatch($entidade)->onQueue('notifications');

        return $entidade;
    }

    public function atualizar({Entidade} $entidade, array $dados): {Entidade}
    {
        $this->validarRegrasDeNegocio($dados, $entidade);

        return $this->repository->atualizar($entidade, $dados);
    }

    public function deletar({Entidade} $entidade): void
    {
        // Verificar dependências antes de deletar
        if ($entidade->{relacionamento}()->exists()) {
            throw new \DomainException(
                'Não é possível excluir: existem {dependencias} vinculados.'
            );
        }

        $this->repository->deletar($entidade);
    }

    // ── Regras de negócio privadas ────────────────────────────────────────────
    private function validarRegrasDeNegocio(array $dados, ?{Entidade} $entidade = null): void
    {
        // Exemplo de regra:
        // if ($dados['valor'] > 5000 && empty($dados['aprovador_id'])) {
        //     throw new \DomainException('Valores acima de R$5.000 precisam de aprovação.');
        // }
    }
}
```

## Regras de Service

- **Toda** regra de negócio fica aqui — nunca no Controller ou Model
- Lançar `\DomainException` para erros de negócio (não de validação)
- Jobs sempre disparados no Service, nunca no Controller
- Não acessar o banco diretamente — sempre via Repository
- Métodos devem ter responsabilidade única e nomes descritivos
