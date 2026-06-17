<div>
    @if ($tituloId && $titulo)
    <div class="fixed inset-0 z-50 flex items-center justify-center">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-50" wire:click="fechar"></div>

        <div class="relative bg-white rounded-lg shadow-xl w-full max-w-lg mx-4">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <div>
                    <h3 class="text-base font-semibold text-gray-900">Registrar Baixa</h3>
                    <p class="text-xs text-gray-500 mt-0.5">{{ $titulo->descricao }}</p>
                </div>
                <button wire:click="fechar" class="text-gray-400 hover:text-gray-700 text-2xl leading-none">&times;</button>
            </div>

            <form wire:submit.prevent="registrar" class="px-6 py-4 space-y-4">

                {{-- Resumo financeiro --}}
                <div class="bg-gray-50 rounded-lg p-3 grid grid-cols-3 gap-2 text-center">
                    <div>
                        <p class="text-xs text-gray-400">Valor Original</p>
                        <p class="font-mono font-semibold text-sm">R$ {{ number_format($titulo->valor_original, 2, ',', '.') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Já Pago</p>
                        <p class="font-mono font-semibold text-sm text-green-600">R$ {{ number_format($titulo->valor_pago, 2, ',', '.') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Saldo</p>
                        <p class="font-mono font-bold text-sm text-red-600">R$ {{ number_format($titulo->saldo, 2, ',', '.') }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Data do Pagamento *</label>
                        <input wire:model.defer="data_pagamento" type="date"
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm @error('data_pagamento') border-red-500 @enderror">
                        @error('data_pagamento') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Valor Pago (R$) *</label>
                        <input wire:model.defer="valor" type="number" step="0.01" min="0.01"
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm @error('valor') border-red-500 @enderror">
                        @error('valor') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Desconto (R$)</label>
                        <input wire:model.defer="desconto" type="number" step="0.01" min="0"
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Juros / Multa (R$)</label>
                        <input wire:model.defer="acrescimo" type="number" step="0.01" min="0"
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Conta Bancária</label>
                    <select wire:model.defer="conta_bancaria_id" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="">— Não informado —</option>
                        @foreach ($contas as $c)
                            <option value="{{ $c->id }}">{{ $c->nome_conta }} ({{ $c->nome_banco }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Observações</label>
                    <input wire:model.defer="observacoes" type="text"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>

                <div class="flex justify-end gap-3 pt-2 border-t border-gray-100">
                    <button type="button" wire:click="fechar"
                            class="px-4 py-2 border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-50">
                        Cancelar
                    </button>
                    <button type="submit"
                            class="px-5 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700"
                            wire:loading.attr="disabled">
                        <span wire:loading.remove>Confirmar Baixa</span>
                        <span wire:loading>Registrando...</span>
                    </button>
                </div>
            </form>

            {{-- Histórico de baixas --}}
            @if ($titulo->pagamentos->count() > 0)
            <div class="border-t border-gray-100 px-6 py-3 max-h-40 overflow-y-auto">
                <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Histórico de Baixas</p>
                @foreach ($titulo->pagamentos as $pg)
                <div class="flex justify-between items-center text-xs py-1.5 border-b border-gray-50">
                    <span class="text-gray-500">{{ $pg->data_pagamento->format('d/m/Y') }}</span>
                    <span class="font-mono font-semibold text-green-700">R$ {{ number_format($pg->valor, 2, ',', '.') }}</span>
                    <span class="text-gray-400 truncate max-w-xs">{{ $pg->observacoes }}</span>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
    @endif
</div>
