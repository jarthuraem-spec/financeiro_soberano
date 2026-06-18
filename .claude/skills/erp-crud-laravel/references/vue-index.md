# Template — Vue Index Page

```vue
<script setup>
import { ref } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { useToast } from 'primevue/usetoast'
import { useConfirm } from 'primevue/useconfirm'

defineOptions({ layout: AppLayout })

const props = defineProps({
  registros: Object,   // paginado do Laravel
  filtros: Object,
})

const toast    = useToast()
const confirm  = useConfirm()
const page     = usePage()

// Flash messages
if (page.props.flash?.success) {
  toast.add({ severity: 'success', summary: page.props.flash.success, life: 4000 })
}
if (page.props.flash?.error) {
  toast.add({ severity: 'error', summary: page.props.flash.error, life: 6000 })
}

// Filtros reativos
const busca  = ref(props.filtros?.busca ?? '')
const status = ref(props.filtros?.status ?? '')

function filtrar() {
  router.get(route('{modulo}.{entidade}s.index'), {
    busca:  busca.value,
    status: status.value,
  }, { preserveState: true, replace: true })
}

function limparFiltros() {
  busca.value  = ''
  status.value = ''
  filtrar()
}

// Delete com confirmação
function confirmarDelete(registro) {
  confirm.require({
    message:       `Deseja excluir "${registro.{campo_label}}"?`,
    header:        'Confirmar exclusão',
    icon:          'pi pi-exclamation-triangle',
    acceptLabel:   'Excluir',
    rejectLabel:   'Cancelar',
    acceptClass:   'p-button-danger',
    accept: () => {
      router.delete(route('{modulo}.{entidade}s.destroy', registro.id), {
        onSuccess: () => toast.add({ severity: 'success', summary: 'Removido com sucesso.', life: 3000 }),
        onError:   () => toast.add({ severity: 'error',   summary: 'Erro ao remover.', life: 5000 }),
      })
    },
  })
}
</script>

<template>
  <div>
    <Toast />
    <ConfirmDialog />

    <!-- Cabeçalho -->
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-semibold text-surface-800">{Entidade}s</h1>
      <Button
        v-if="$page.props.auth.user"
        label="Novo"
        icon="pi pi-plus"
        :href="route('{modulo}.{entidade}s.create')"
        as="a"
      />
    </div>

    <!-- Filtros -->
    <div class="flex gap-3 mb-4">
      <InputText
        v-model="busca"
        placeholder="Buscar..."
        class="w-64"
        @keyup.enter="filtrar"
      />
      <Button label="Filtrar" icon="pi pi-search" @click="filtrar" />
      <Button label="Limpar"  icon="pi pi-times"  severity="secondary" @click="limparFiltros" />
    </div>

    <!-- Tabela -->
    <DataTable
      :value="registros.data"
      :rows="registros.per_page"
      :totalRecords="registros.total"
      lazy
      paginator
      class="p-datatable-sm"
    >
      <Column field="{campo1}" header="{Label1}" sortable />
      <Column field="{campo2}" header="{Label2}" sortable />

      <!-- Ações -->
      <Column header="Ações" style="width: 120px">
        <template #body="{ data }">
          <div class="flex gap-2">
            <Button
              icon="pi pi-pencil"
              severity="secondary"
              size="small"
              text
              :as="'a'"
              :href="route('{modulo}.{entidade}s.edit', data.id)"
            />
            <Button
              icon="pi pi-trash"
              severity="danger"
              size="small"
              text
              @click="confirmarDelete(data)"
            />
          </div>
        </template>
      </Column>
    </DataTable>
  </div>
</template>
```

---

# Template — Vue Form Page

```vue
<script setup>
import { useForm } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { useToast } from 'primevue/usetoast'

defineOptions({ layout: AppLayout })

const props = defineProps({
  registro: Object,   // null = create, objeto = edit
})

const toast  = useToast()
const isEdit = computed(() => !!props.registro)

const form = useForm({
  {campo1}: props.registro?.{campo1} ?? '',
  {campo2}: props.registro?.{campo2} ?? '',
  // ...
})

function salvar() {
  if (isEdit.value) {
    form.put(route('{modulo}.{entidade}s.update', props.registro.id), {
      onError: () => toast.add({ severity: 'error', summary: 'Corrija os erros.', life: 4000 }),
    })
  } else {
    form.post(route('{modulo}.{entidade}s.store'), {
      onError: () => toast.add({ severity: 'error', summary: 'Corrija os erros.', life: 4000 }),
    })
  }
}
</script>

<template>
  <div class="max-w-2xl">
    <Toast />

    <!-- Breadcrumb -->
    <Breadcrumb :model="[
      { label: '{Modulo}' },
      { label: '{Entidade}s', url: route('{modulo}.{entidade}s.index') },
      { label: isEdit ? 'Editar' : 'Novo' },
    ]" class="mb-6" />

    <Card>
      <template #content>
        <div class="flex flex-col gap-4">

          <!-- Campo texto -->
          <div class="flex flex-col gap-1">
            <label class="font-medium">{Label Campo1} *</label>
            <InputText
              v-model="form.{campo1}"
              :invalid="!!form.errors.{campo1}"
              class="w-full"
            />
            <small class="text-red-500" v-if="form.errors.{campo1}">
              {{ form.errors.{campo1} }}
            </small>
          </div>

          <!-- Repita para cada campo -->

        </div>
      </template>

      <template #footer>
        <div class="flex justify-end gap-3">
          <Button
            label="Cancelar"
            severity="secondary"
            :as="'a'"
            :href="route('{modulo}.{entidade}s.index')"
          />
          <Button
            :label="isEdit ? 'Salvar' : 'Criar'"
            icon="pi pi-check"
            :loading="form.processing"
            @click="salvar"
          />
        </div>
      </template>
    </Card>
  </div>
</template>
```

## Regras de Vue

- Usar `useForm` do Inertia — nunca `fetch` ou `axios` direto para CRUD
- Exibir `form.errors.campo` abaixo de cada input com classe `text-red-500`
- Botão submit com `:loading="form.processing"` — nunca desabilitar manualmente
- Delete sempre com `ConfirmDialog` — nunca deletar diretamente
- Flash messages via `$page.props.flash` lido no `onMounted` ou via watcher
- Nunca tomar decisão de autorização no Vue — só exibir o que o backend permite
