<div>
    <form wire:submit.prevent="salvar" class="space-y-6">

        {{-- Tipo --}}
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-base font-semibold text-gray-700 mb-4">Tipo de Pessoa</h3>
            <div class="flex gap-6">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="radio" wire:model="tipo" value="PF" class="text-indigo-600">
                    <span class="text-sm font-medium">Pessoa Física (PF)</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="radio" wire:model="tipo" value="PJ" class="text-indigo-600">
                    <span class="text-sm font-medium">Pessoa Jurídica (PJ)</span>
                </label>
            </div>
        </div>

        {{-- Dados principais --}}
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-base font-semibold text-gray-700 mb-4">Dados Principais</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div class="{{ $tipo === 'PJ' ? 'md:col-span-2' : '' }}">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ $tipo === 'PJ' ? 'Razão Social' : 'Nome Completo' }} *
                    </label>
                    <input wire:model.defer="nome" type="text"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500 @error('nome') border-red-500 @enderror">
                    @error('nome') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                @if ($tipo === 'PJ')
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nome Fantasia</label>
                        <input wire:model.defer="nome_fantasia" type="text"
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">CNPJ</label>
                        <input wire:model.defer="cnpj" type="text" placeholder="00.000.000/0000-00"
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Inscrição Estadual</label>
                        <input wire:model.defer="ie" type="text"
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Inscrição Municipal</label>
                        <input wire:model.defer="im" type="text"
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                    </div>
                @else
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">CPF</label>
                        <input wire:model.defer="cpf" type="text" placeholder="000.000.000-00"
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">RG</label>
                        <input wire:model.defer="rg" type="text"
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Data de Nascimento</label>
                        <input wire:model.defer="data_nascimento" type="date"
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                    </div>
                @endif
            </div>
        </div>

        {{-- Contato --}}
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-base font-semibold text-gray-700 mb-4">Contato</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">E-mail</label>
                    <input wire:model.defer="email" type="email"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm @error('email') border-red-500 @enderror">
                    @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Telefone</label>
                    <input wire:model.defer="telefone" type="text" placeholder="(00) 0000-0000"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Celular</label>
                    <input wire:model.defer="celular" type="text" placeholder="(00) 00000-0000"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Site</label>
                    <input wire:model.defer="site" type="text" placeholder="www.exemplo.com.br"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>
            </div>
        </div>

        {{-- Endereço --}}
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-base font-semibold text-gray-700 mb-4">Endereço</h3>
            <div class="grid grid-cols-1 md:grid-cols-6 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">CEP</label>
                    <div class="flex gap-2">
                        <input wire:model.defer="cep" wire:keydown.enter.prevent="buscarCep"
                               type="text" placeholder="00000-000"
                               class="flex-1 border-gray-300 rounded-md shadow-sm text-sm">
                        <button type="button" wire:click="buscarCep"
                                class="px-3 py-2 bg-gray-100 border border-gray-300 rounded-md text-sm hover:bg-gray-200">
                            <span wire:loading.remove wire:target="buscarCep">Buscar</span>
                            <span wire:loading wire:target="buscarCep">...</span>
                        </button>
                    </div>
                </div>

                <div class="md:col-span-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Logradouro</label>
                    <input wire:model.defer="logradouro" type="text"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>

                <div class="md:col-span-1">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Número</label>
                    <input wire:model.defer="numero" type="text"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Complemento</label>
                    <input wire:model.defer="complemento" type="text"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>

                <div class="md:col-span-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bairro</label>
                    <input wire:model.defer="bairro" type="text"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>

                <div class="md:col-span-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Cidade</label>
                    <input wire:model.defer="cidade" type="text"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">UF</label>
                    <select wire:model.defer="uf" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        <option value=""></option>
                        @foreach (['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'] as $estado)
                            <option value="{{ $estado }}">{{ $estado }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- Observações e situação --}}
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-base font-semibold text-gray-700 mb-4">Informações Adicionais</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Observações</label>
                    <textarea wire:model.defer="observacoes" rows="3"
                              class="w-full border-gray-300 rounded-md shadow-sm text-sm"></textarea>
                </div>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" wire:model.defer="ativo" class="rounded text-indigo-600">
                    <span class="text-sm font-medium text-gray-700">Pessoa ativa</span>
                </label>
            </div>
        </div>

        {{-- Botões --}}
        <div class="flex items-center justify-between">
            <a href="{{ route('pessoas.index') }}"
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
