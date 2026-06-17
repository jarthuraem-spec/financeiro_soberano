<div>
    <form wire:submit.prevent="salvar" class="space-y-6">

        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-base font-semibold text-gray-700 mb-4">Dados da Conta</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                {{-- Conta pai --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Conta Pai (grupo)</label>
                    <select wire:model="parent_id" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="">— Conta raiz (nível 1) —</option>
                        @foreach ($pais as $pai)
                            <option value="{{ $pai->id }}">
                                {{ str_repeat('  ', $pai->nivel - 1) }}{{ $pai->codigo }} — {{ $pai->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Código --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Código *</label>
                    <input wire:model.defer="codigo" type="text" placeholder="Ex: 1.1.01"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm font-mono @error('codigo') border-red-500 @enderror">
                    @error('codigo') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Nome --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nome *</label>
                    <input wire:model.defer="nome" type="text" placeholder="Ex: Caixa e Equivalentes"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm @error('nome') border-red-500 @enderror">
                    @error('nome') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Tipo --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipo *</label>
                    <select wire:model="tipo" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="ATIVO">Ativo</option>
                        <option value="PASSIVO">Passivo</option>
                        <option value="PATRIMONIO">Patrimônio Líquido</option>
                        <option value="RECEITA">Receita</option>
                        <option value="DESPESA">Despesa</option>
                        <option value="CUSTO">Custo</option>
                    </select>
                </div>

                {{-- Natureza --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Natureza *</label>
                    <select wire:model.defer="natureza" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="DEVEDORA">Devedora (D) — aumenta a débito</option>
                        <option value="CREDORA">Credora (C) — aumenta a crédito</option>
                    </select>
                    <p class="mt-1 text-xs text-gray-400">Preenchida automaticamente conforme o tipo.</p>
                </div>

                {{-- Opções --}}
                <div class="md:col-span-2 flex flex-col sm:flex-row gap-4 pt-2">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" wire:model.defer="aceita_lancamento" class="rounded text-indigo-600">
                        <span class="text-sm text-gray-700">
                            <span class="font-medium">Aceita lançamentos</span>
                            <span class="text-gray-400 text-xs ml-1">(conta analítica — nível mais baixo)</span>
                        </span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" wire:model.defer="ativo" class="rounded text-indigo-600">
                        <span class="text-sm font-medium text-gray-700">Conta ativa</span>
                    </label>
                </div>
            </div>
        </div>

        {{-- Botões --}}
        <div class="flex items-center justify-between">
            <a href="{{ route('plano-contas.index') }}"
               class="px-4 py-2 border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-50">
                Cancelar
            </a>
            <button type="submit"
                    class="px-6 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 disabled:opacity-50"
                    wire:loading.attr="disabled">
                <span wire:loading.remove>Salvar</span>
                <span wire:loading>Salvando...</span>
            </button>
        </div>

    </form>
</div>
