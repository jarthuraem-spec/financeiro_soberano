<div>
    {{-- Botão de trigger --}}
    <button wire:click="abrir"
            class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 shadow">
        + Conectar Banco
    </button>

    @if ($aberto)
    <div class="fixed inset-0 z-50 flex items-center justify-center">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-50" wire:click="fechar"></div>

        <div class="relative bg-white rounded-xl shadow-2xl w-full max-w-md mx-4">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-base font-semibold text-gray-900">Conectar ao Open Finance Brasil</h3>
                <p class="text-xs text-gray-500 mt-0.5">Escolha o banco e o ambiente para iniciar a autorização.</p>
            </div>

            <div class="px-6 py-5 space-y-4">

                {{-- Banco --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Instituição Financeira *</label>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach (\App\Models\OpenFinanceConexao::$bancos as $cod => $banco)
                            <button type="button"
                                    wire:click="$set('codigoBanco', '{{ $cod }}')"
                                    class="p-2 text-xs rounded-lg border-2 text-center transition-colors
                                           {{ $codigoBanco === $cod
                                               ? 'border-indigo-500 bg-indigo-50 text-indigo-700 font-semibold'
                                               : 'border-gray-200 hover:border-gray-400 text-gray-600' }}">
                                <span class="font-mono text-gray-400 block text-xs">{{ $cod }}</span>
                                {{ $banco['nome'] }}
                            </button>
                        @endforeach
                    </div>
                    @error('codigoBanco') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Estabelecimento --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Estabelecimento (opcional)</label>
                    <select wire:model.defer="estabelecimento_id" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="">— Nenhum —</option>
                        @foreach ($estabelecimentos as $est)
                            <option value="{{ $est->id }}">{{ $est->nome_fantasia ?: $est->razao_social }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Ambiente --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Ambiente *</label>
                    <div class="flex gap-3">
                        <label class="flex items-center gap-2 cursor-pointer p-3 rounded-lg border-2 flex-1
                                      {{ $ambiente === 'SANDBOX' ? 'border-green-500 bg-green-50' : 'border-gray-200' }}">
                            <input type="radio" wire:model="ambiente" value="SANDBOX" class="text-green-600">
                            <div>
                                <p class="text-sm font-medium text-gray-800">Sandbox</p>
                                <p class="text-xs text-gray-500">Dados simulados, sem OAuth</p>
                            </div>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer p-3 rounded-lg border-2 flex-1
                                      {{ $ambiente === 'PRODUCAO' ? 'border-blue-500 bg-blue-50' : 'border-gray-200' }}">
                            <input type="radio" wire:model="ambiente" value="PRODUCAO" class="text-blue-600">
                            <div>
                                <p class="text-sm font-medium text-gray-800">Produção</p>
                                <p class="text-xs text-gray-500">Requer certificado BCB</p>
                            </div>
                        </label>
                    </div>
                    @if ($ambiente === 'PRODUCAO')
                        <p class="mt-2 text-xs text-orange-600 bg-orange-50 rounded p-2">
                            ⚠ Produção requer cadastro no Diretório Open Finance Brasil e certificado ICP-Brasil.
                            Configure <code>OPENFINANCE_CLIENT_ID</code>, <code>OPENFINANCE_CERT_PATH</code> e
                            <code>OPENFINANCE_REDIRECT_URI</code> no .env.
                        </p>
                    @endif
                </div>

            </div>

            <div class="px-6 py-3 bg-gray-50 flex justify-end gap-3 rounded-b-xl">
                <button wire:click="fechar" class="px-4 py-2 border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-100">
                    Cancelar
                </button>
                <button wire:click="conectar"
                        class="px-5 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 disabled:opacity-50"
                        wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="conectar">
                        {{ $ambiente === 'SANDBOX' ? 'Conectar (Sandbox)' : 'Autorizar no Banco →' }}
                    </span>
                    <span wire:loading wire:target="conectar">Conectando...</span>
                </button>
            </div>
        </div>
    </div>
    @endif
</div>
