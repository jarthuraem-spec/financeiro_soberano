---
name: erp-task-generator
description: >
  Gera arquivos TASK-NNNNN-nome.md para o ERP Laravel seguindo o padrão do projeto.
  Use esta skill sempre que o usuário pedir para criar uma task, plano de execução,
  instrução para o Claude Code, ou quando mencionar "gera a task de", "cria a task
  para", "preciso da task do", "task para o Claude Code". Também usar quando pedir
  para documentar o que vai ser feito antes de executar.
---

# ERP Task Generator — Skill

## O que é uma Task

Uma Task é um arquivo Markdown autocontido que descreve **o que fazer e como fazer**
para o Claude Code executar sem precisar perguntar nada.

Cada task é também um **registro histórico** — após executada, permanece em
`docs/tasks/` como documentação do que foi construído e por quê.

---

## Nomenclatura obrigatória

```
TASK-NNNNN-descricao-kebab-case.md
```

- `NNNNN` = número sequencial com 5 dígitos, zero-padded: `00001`, `00002`...
- `descricao` = nome curto em kebab-case descrevendo o que a task faz
- Exemplos:
  - `TASK-00001-crud-cliente.md`
  - `TASK-00002-relatorio-contas-pagar.md`
  - `TASK-00003-job-envio-email.md`

---

## Onde salvar

### Tasks de módulo específico
```
Modules/{NomeModulo}/docs/tasks/TASK-NNNNN-descricao.md
```
A sequência numérica é **por módulo** — cada módulo começa do 00001.

Exemplos:
```
Modules/Cadastro/docs/tasks/
├── TASK-00001-crud-cliente.md
├── TASK-00002-crud-fornecedor.md
└── TASK-00003-crud-produto.md

Modules/Financeiro/docs/tasks/
├── TASK-00001-crud-conta-pagar.md
└── TASK-00002-relatorio-fluxo-caixa.md
```

### Tasks globais (arquitetura, infra, Core)
```
src/docs/tasks/TASK-NNNNN-descricao.md
```
Sequência global independente dos módulos.

---

## Passo 1 — Entender o que gerar

Antes de escrever a task, extrair da conversa:

1. **Qual módulo** — ex: Cadastro, Financeiro, Core, global
2. **O que fazer** — CRUD, relatório, job, componente Vue, migration, etc.
3. **Entidade ou funcionalidade** — ex: Cliente, ContaPagar, EnvioEmail
4. **O que já existe** — para não recriar (ler CLAUDE.md e spec.md do módulo)
5. **Dependências** — o que precisa existir antes de executar esta task
6. **Próximo número** — perguntar ao usuário ou inferir da sequência existente

---

## Passo 2 — Estrutura obrigatória da Task

Todo arquivo TASK deve seguir esta estrutura:

```markdown
# Task: {Título descritivo}

**Arquivo:** `TASK-NNNNN-descricao.md`
**Módulo:** {NomeModulo} ou Global
**Criado em:** {data}
**Status:** 🔴 Pendente

> Status: 🔴 Pendente · 🟡 Em execução · 🟢 Concluída · ⚫ Cancelada

---

## Contexto

{O que motivou essa task. Qual problema resolve. Referências a ADRs ou specs.}

## O que já existe — NÃO recriar

{Lista do que já está implementado para o Claude Code não duplicar}

- `NomeArquivo.php` ✅
- `NomeComponente.vue` ✅

## Dependências

{O que precisa estar pronto antes de executar esta task}

- [ ] TASK-NNNNN-outra-task.md concluída
- [ ] Migration X rodada

## Arquivos a criar / modificar

{Árvore de arquivos com indicação de criar ou modificar}

```
Modules/NomeModulo/
├── Models/
│   └── NomeModel.php              ← criar
└── Http/Controllers/
    └── NomeController.php         ← modificar
```

## Especificação detalhada

{Conteúdo completo ou especificação precisa de cada arquivo.
O Claude Code deve conseguir executar sem perguntar nada.}

### 1. NomeArquivo.php

{código completo ou especificação detalhada com regras}

### 2. NomeComponente.vue

{código completo ou especificação detalhada}

## Ordem de execução

1. {primeiro passo}
2. {segundo passo}
3. {terceiro passo}

## Verificação final

- [ ] {item verificável 1}
- [ ] {item verificável 2}
- [ ] Testes passando: `php artisan test --filter={NomeTeste}`
```

---

## Passo 3 — Regras de qualidade da Task

### A task deve ser autocontida
O Claude Code não deve precisar perguntar nada para executar.
Se precisaria perguntar, a task está incompleta.

### Especifique valores exatos
❌ "criar os campos necessários"
✅ "criar os campos: `nome` (string 100, obrigatório), `cpf_cnpj` (string 18, único)"

### Referencie o que já existe
Sempre listar o que NÃO precisa ser criado — evita retrabalho e conflitos.

### Ordem de execução importa
Listar passos em ordem de dependência:
migration → model → policy → repository → service → request → controller → rotas → vue → testes → seeder

### Verificação deve ser objetiva
❌ "verificar se funciona"
✅ "GET /cadastro/clientes retorna 200 com lista paginada"
✅ "criar cliente com CPF duplicado retorna erro 422"

---

## Passo 4 — Templates por tipo de task

### CRUD completo
Usar a skill `erp-crud-laravel` para gerar o conteúdo detalhado.
A task de CRUD inclui: migration, model, policy, repository, service, requests, controller, rotas, vue (index + form), testes, seeder de permissions.

### Relatório PDF
Estrutura: Job de geração + dompdf + rota de download + botão na tela.
Seções: layout do PDF, dados necessários, fila utilizada (`documents`), como acionar.

### Job / Fila
Estrutura: Job class, quando dispara, qual fila, retry policy, o que fazer em falha.

### Componente Vue
Estrutura: props, emits, comportamento, visual (ASCII wireframe), como usar.

### Migration
Estrutura: campos, tipos, índices, FKs, rollback. Lembrar que migrations são imutáveis.

### Configuração / Infra
Estrutura: arquivos a modificar, valores exatos, como verificar que funcionou.

---

## Passo 5 — Checklist antes de entregar a task

- [ ] Título claro e descritivo
- [ ] Número sequencial correto para o módulo/escopo
- [ ] Status marcado como 🔴 Pendente
- [ ] Seção "O que já existe" preenchida
- [ ] Dependências listadas
- [ ] Árvore de arquivos completa
- [ ] Especificação detalhada o suficiente para executar sem perguntas
- [ ] Ordem de execução correta (respeita dependências)
- [ ] Verificação com itens objetivos e testáveis
- [ ] Caminho de destino informado ao usuário: `Modules/X/docs/tasks/TASK-NNNNN-x.md`

---

## Exemplo de saída

Quando o usuário pedir "cria a task para o CRUD de Cliente no módulo Cadastro",
a skill deve:

1. Perguntar qual é o próximo número (ou sugerir 00001 se for o primeiro)
2. Perguntar os campos da entidade se não foram informados
3. Gerar o arquivo completo seguindo a estrutura acima
4. Informar onde salvar: `Modules/Cadastro/docs/tasks/TASK-00001-crud-cliente.md`
5. Sugerir commitar após salvar:
   ```bash
   git add Modules/Cadastro/docs/tasks/
   git commit -m "docs(cadastro): task CRUD cliente"
   ```
