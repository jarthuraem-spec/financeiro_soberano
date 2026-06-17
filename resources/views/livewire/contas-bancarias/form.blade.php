<div>
    <form wire:submit.prevent="salvar" class="space-y-6">

        {{-- Identificação --}}
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-base font-semibold text-gray-700 mb-4">Identificação da Conta</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nome / Apelido da Conta *</label>
                    <input wire:model.defer="nome_conta" type="text"
                           placeholder="Ex: Bradesco Corrente Principal, Nubank PJ..."
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm @error('nome_conta') border-red-500 @enderror">
                    @error('nome_conta') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Banco *</label>
                    <select wire:model="codigo_banco"
                            class="w-full border-gray-300 rounded-md shadow-sm text-sm @error('codigo_banco') border-red-500 @enderror">
                        <option value="">— Selecione —</option>
                        @foreach ($bancos as $cod => $nome)
                            <option value="{{ $cod }}">{{ $cod }} — {{ $nome }}</option>
                        @endforeach
                    </select>
                    @error('codigo_banco') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nome do Banco *</label>
                    <input wire:model.defer="nome_banco" type="text"
                           placeholder="Preenchido automaticamente"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm bg-gray-50">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de Conta *</label>
                    <select wire:model.defer="tipo_conta" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="CORRENTE">Conta Corrente</option>
                        <option value="POUPANCA">Poupança</option>
                        <option value="PAGAMENTO">Conta Pagamento</option>
                        <option value="INVESTIMENTO">Investimento</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Estabelecimento</label>
                    <select wire:model.defer="estabelecimento_id" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="">— Sem vínculo —</option>
                        @foreach ($estabelecimentos as $est)
                            <option value="{{ $est->id }}">{{ $est->nome_fantasia ?: $est->razao_social }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- Agência e Conta --}}
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-base font-semibold text-gray-700 mb-4">Agência e Conta</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Agência *</label>
                    <div class="flex gap-2">
                        <input wire:model.defer="agencia" type="text" placeholder="0000"
                               class="flex-1 border-gray-300 rounded-md shadow-sm text-sm font-mono @error('agencia') border-red-500 @enderror">
                        <input wire:model.defer="agencia_digito" type="text" placeholder="D"
                               class="w-14 border-gray-300 rounded-md shadow-sm text-sm font-mono text-center" maxlength="2">
                    </div>
                    <p class="mt-0.5 text-xs text-gray-400">Número · Dígito</p>
                    @error('agencia') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Conta *</label>
                    <div class="flex gap-2">
                        <input wire:model.defer="conta_num" type="text" placeholder="000000"
                               class="flex-1 border-gray-300 rounded-md shadow-sm text-sm font-mono @error('conta_num') border-red-500 @enderror">
                        <input wire:model.defer="conta_digito" type="text" placeholder="D"
                               class="w-14 border-gray-300 rounded-md shadow-sm text-sm font-mono text-center" maxlength="2">
                    </div>
                    <p class="mt-0.5 text-xs text-gray-400">Número · Dígito</p>
                    @error('conta_num') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nome do Titular</label>
                    <input wire:model.defer="nome_titular" type="text"
                           placeholder="Deixe em branco se igual ao estabelecimento"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">CPF / CNPJ do Titular</label>
                    <input wire:model.defer="cpf_cnpj_titular" type="text"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm font-mono">
                </div>
            </div>
        </div>

        {{-- Saldo Inicial --}}
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-base font-semibold text-gray-700 mb-4">Saldo Inicial</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Valor (R$) *</label>
                    <input wire:model.defer="saldo_inicial" type="number" step="0.01"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm @error('saldo_inicial') border-red-500 @enderror">
                    <p class="mt-0.5 text-xs text-gray-400">Saldo da conta na data de início de uso no sistema.</p>
                    @error('saldo_inicial') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Data do Saldo Inicial</label>
                    <input wire:model.defer="data_saldo_inicial" type="date"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>
            </div>
        </div>

        {{-- PIX --}}
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-base font-semibold text-gray-700 mb-4">Chave PIX</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipo da Chave</label>
                    <select wire:model.defer="pix_tipo" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="">— Sem chave PIX —</option>
                        <option value="CPF">CPF</option>
                        <option value="CNPJ">CNPJ</option>
                        <option value="EMAIL">E-mail</option>
                        <option value="TELEFONE">Telefone</option>
                        <option value="ALEATORIA">Chave Aleatória</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Chave</label>
                    <input wire:model.defer="pix_chave" type="text"
                           placeholder="Informe a chave PIX registrada..."
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>
            </div>
        </div>

        {{-- Boleto / Convênio --}}
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-base font-semibold text-gray-700 mb-1">Convênio Bancário (Boleto)</h3>
            <p class="text-xs text-gray-400 mb-4">Preencha apenas se este banco gera boletos bancários.</p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Número do Convênio</label>
                    <input wire:model.defer="convenio" type="text"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm font-mono">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Carteira</label>
                    <input wire:model.defer="carteira" type="text"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm font-mono">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Variação da Carteira</label>
                    <input wire:model.defer="variacao_carteira" type="text"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm font-mono">
                </div>
            </div>
        </div>

        {{-- Observações e status --}}
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-base font-semibold text-gray-700 mb-4">Informações Adicionais</h3>
            <div class="space-y-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Observações</label>
                    <textarea wire:model.defer="observacoes" rows="2"
                              class="w-full border-gray-300 rounded-md shadow-sm text-sm"></textarea>
                </div>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" wire:model.defer="ativo" class="rounded text-indigo-600">
                    <span class="text-sm font-medium text-gray-700">Conta ativa</span>
                </label>
            </div>
        </div>

        {{-- Botões --}}
        <div class="flex items-center justify-between">
            <a href="{{ route('contas-bancarias.index') }}"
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
