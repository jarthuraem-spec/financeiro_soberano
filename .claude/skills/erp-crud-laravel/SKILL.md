---
name: erp-crud-laravel
description: >
  Gera CRUDs completos para o ERP Laravel 12 seguindo a arquitetura do projeto:
  módulos nwidart, padrão Repository+Service+Controller thin, Inertia.js + Vue 3 +
  PrimeVue 4, controle de acesso via Spatie Permission com Policy, FormRequest com
  validação, soft delete, auditoria via Activitylog e testes Pest.
  Use esta skill sempre que o usuário pedir para criar um CRUD, cadastro, tela de
  listagem, formulário, módulo novo ou qualquer funcionalidade que envolva criar,
  listar, editar ou excluir registros no ERP. Também usar quando pedir uma "task
  para o Claude Code" envolvendo CRUD, ou quando mencionar entidades como Cliente,
  Fornecedor, Produto, Pedido, Conta, etc.
---

# ERP CRUD Laravel — Skill

## Contexto do Projeto

Stack obrigatória:
- **Backend**: Laravel 12, PHP 8.3, PostgreSQL 16, Redis
- **Módulos**: nwidart/laravel-modules — todo código fica em `Modules/NomeModulo/`
- **Frontend**: Inertia.js + Vue 3 + PrimeVue 4 + Tailwind CSS + Pinia
- **Acesso**: Spatie Permission (roles + permissions + permissions diretas por usuário)
- **Auditoria**: Spatie Activitylog em todo model relevante
- **Testes**: Pest PHP
- **Controller base**: `App\Http\Controllers\Controller` com trait `AuthorizesRequests`

Antes de gerar qualquer coisa, ler o contexto completo em:
→ `src/CLAUDE.md` (padrões do projeto)
→ `src/docs/decisoes/ADR-001-modulo-cadastro-base-mestra.md` (onde ficam entidades compartilhadas)

---

## Passo 1 — Entender o que gerar

Extrair da conversa ou perguntar ao usuário:

1. **Nome do módulo** — ex: `Cadastro`, `Financeiro`, `Vendas`
2. **Nome da entidade** — ex: `Cliente`, `ContaPagar`, `Pedido`
3. **Campos da entidade** — nome, tipo, obrigatório, único, relacionamentos
4. **Regras de negócio** — o que não pode, limites, dependências entre campos
5. **Ações disponíveis** — visualizar / criar / editar / excluir / outras (aprovar, baixar, etc.)
6. **Soft delete** — padrão sim, confirmar se não
7. **Relacionamentos** — pertence a qual outra entidade? (sempre verificar ADR-001)

Se a entidade é compartilhada entre módulos (Cliente, Produto, Fornecedor) → **vai para `Módulo Cadastro`**.
Se a entidade só existe dentro de um módulo (ItemPedido, Parcela) → **vai para o módulo dono**.

---

## Passo 2 — Estrutura de arquivos a gerar

Para uma entidade `NomeEntidade` no `Modules/NomeModulo/`:

```
Modules/NomeModulo/
├── database/
│   └── migrations/
│       └── xxxx_create_nome_entidades_table.php
├── Models/
│   └── NomeEntidade.php
├── Policies/
│   └── NomeEntidadePolicy.php
├── Repositories/
│   └── NomeEntidadeRepository.php
├── Services/
│   └── NomeEntidadeService.php
├── Http/
│   ├── Controllers/
│   │   └── NomeEntidadeController.php
│   └── Requests/
│       ├── StoreNomeEntidadeRequest.php
│       └── UpdateNomeEntidadeRequest.php
└── routes/web.php  (modificar — adicionar rotas)

resources/js/Pages/NomeModulo/NomeEntidades/
├── Index.vue
└── Form.vue

tests/
├── Unit/NomeModulo/NomeEntidadeServiceTest.php
└── Feature/NomeModulo/NomeEntidadeTest.php
```

---

## Passo 3 — Regras obrigatórias de segurança

Todo CRUD deve seguir **todas** as regras abaixo sem exceção:

### Backend
1. Middleware `auth` em todas as rotas
2. Middleware `permission:modulo.entidade.acao` nas rotas
3. Policy com método `before()` para admin + métodos por ação
4. FormRequest com validação completa — nunca validar no controller
5. Soft delete por padrão (`SoftDeletes` no model + `$table->softDeletes()`)
6. Auditoria: trait `LogsActivity` + `getActivitylogOptions()` no model
7. Senhas e dados sensíveis nunca expostos via Inertia props
8. Nunca usar `env()` diretamente no código — sempre `config()`
9. IDs sequenciais nunca expostos em URLs críticas — usar route model binding

### Frontend
10. Nunca tomar decisão de acesso no Vue — só exibir o que o backend autoriza
11. Confirmação antes de qualquer DELETE via Dialog do PrimeVue
12. Loading state no botão de submit durante o POST/PUT
13. Flash messages via Toast do PrimeVue lendo `$page.props.flash`

---

## Passo 4 — Templates de cada arquivo

Ler o arquivo de referência completo correspondente:

- **Migration** → `references/migration.md`
- **Model** → `references/model.md`
- **Policy** → `references/policy.md`
- **Repository** → `references/repository.md`
- **Service** → `references/service.md`
- **FormRequests** → `references/requests.md`
- **Controller** → `references/controller.md`
- **Rotas** → `references/routes.md`
- **Vue Index** → `references/vue-index.md`
- **Vue Form** → `references/vue-form.md`
- **Testes** → `references/testes.md`

---

## Passo 5 — Nomenclatura obrigatória

| Elemento | Padrão | Exemplo |
|---|---|---|
| Tabela | `snake_case` plural com prefixo do módulo | `cadastro_clientes` |
| Model | `PascalCase` singular | `Cliente` |
| Controller | `PascalCase` + Controller | `ClienteController` |
| Service | `PascalCase` + Service | `ClienteService` |
| Repository | `PascalCase` + Repository | `ClienteRepository` |
| Policy | `PascalCase` + Policy | `ClientePolicy` |
| Job | Verbo + Entidade + Job | `EnviarEmailClienteJob` |
| Permission | `kebab-case` com pontos | `cadastro.clientes.visualizar` |
| Rota | `kebab-case` com pontos | `cadastro.clientes.index` |
| Vue Page | `PascalCase` | `ClienteIndex.vue`, `ClienteForm.vue` |
| Pinia store | camelCase + Store | `useClienteStore` |

---

## Passo 6 — Permissions padrão por CRUD

Gerar sempre esse conjunto mínimo:
```
modulo.entidade.visualizar   → index + show
modulo.entidade.criar        → create + store
modulo.entidade.editar       → edit + update
modulo.entidade.excluir      → destroy
```

Ações extras comuns (gerar só se necessário):
```
modulo.entidade.aprovar
modulo.entidade.exportar
modulo.entidade.imprimir
```

Adicionar as permissions no seeder do módulo e atribuir ao role `admin`.

---

## Passo 7 — Checklist de verificação final

Antes de entregar a task, verificar se inclui:

- [ ] Migration com índices nos campos de busca e FKs
- [ ] Model com `$fillable`, `$casts`, `SoftDeletes`, `LogsActivity`
- [ ] Policy com `before()` + todos os métodos das ações
- [ ] Policy registrada no ServiceProvider do módulo
- [ ] Repository com `listarPorFiltros()` retornando paginado
- [ ] Service com regras de negócio — nunca no controller
- [ ] FormRequests separados para Store e Update
- [ ] Controller thin — só recebe, delega, responde
- [ ] Rotas com middleware `auth` + `permission`
- [ ] Index.vue com DataTable paginado + filtros + botões de ação
- [ ] Form.vue com validação client-side + loading + cancelar
- [ ] Confirmação de delete via Dialog
- [ ] Toast de sucesso/erro via flash
- [ ] Teste unitário do Service (regra de negócio)
- [ ] Teste feature do Controller (fluxo HTTP)
- [ ] Seeder com permissions + atribuição ao admin
- [ ] Item de menu adicionado na tabela `menus` via seeder

---

## Formato de saída

Gerar sempre um arquivo `TASK-crud-[nome-entidade].md` com:

1. Contexto do que já existe (não recriar)
2. Arquivos a criar com conteúdo completo ou especificação detalhada
3. Ordem de execução numerada
4. Checklist de verificação final

O arquivo deve ser autocontido — o Claude Code deve conseguir executar sem precisar perguntar nada.
