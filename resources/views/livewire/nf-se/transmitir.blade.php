<div>
    @if ($nfseId && $nfse)
    <div class="fixed inset-0 z-50 flex items-center justify-center">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-50" wire:click="fechar"></div>

        <div class="relative bg-white rounded-lg shadow-xl w-full max-w-lg mx-4">
            @if (!$cancelando)
            {{-- Painel de Transmissão --}}
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-base font-semibold text-gray-900">Transmitir NFS-e para a Prefeitura</h3>
                <p class="text-xs text-gray-500 mt-0.5">{{ $nfse->estabelecimento->prefeitura ?? '' }} —
                    {{ $nfse->estabelecimento->ambiente_nfse === 'HOMOLOGACAO' ? '⚠ HOMOLOGAÇÃO' : 'PRODUÇÃO' }}</p>
            </div>
            <div class="px-6 py-4 space-y-3">
                <dl class="grid grid-cols-2 gap-x-4 gap-y-2 text-sm">
                    <div><dt class="text-xs text-gray-400">RPS</dt><dd class="font-medium">{{ $nfse->numero_rps }}/{{ $nfse->serie_rps }}</dd></div>
                    <div><dt class="text-xs text-gray-400">Data</dt><dd>{{ $nfse->data_emissao->format('d/m/Y') }}</dd></div>
                    <div><dt class="text-xs text-gray-400">Tomador</dt><dd class="truncate">{{ $nfse->tomador_razao_social ?: 'Não informado' }}</dd></div>
                    <div><dt class="text-xs text-gray-400">Valor do Serviço</dt><dd class="font-bold">R$ {{ number_format($nfse->valor_servico, 2, ',', '.') }}</dd></div>
                    <div><dt class="text-xs text-gray-400">ISS</dt><dd>R$ {{ number_format($nfse->valor_iss, 2, ',', '.') }}</dd></div>
                    <div><dt class="text-xs text-gray-400">Valor Líquido</dt><dd class="font-semibold text-green-700">R$ {{ number_format($nfse->valor_liquido, 2, ',', '.') }}</dd></div>
                </dl>
                <div class="text-xs text-gray-500 bg-yellow-50 border border-yellow-200 rounded p-2">
                    <strong>Atenção:</strong> A transmissão é irreversível. Após autorizada, use "Cancelar" se necessário.
                    @if (!$nfse->estabelecimento->certificado_digital_path)
                        <br><strong class="text-orange-600">Certificado digital não configurado</strong> — o envio poderá falhar em produção. Configure o certificado .pfx em Estabelecimentos.
                    @endif
                </div>
            </div>
            <div class="px-6 py-3 bg-gray-50 flex justify-end gap-3 rounded-b-lg">
                <button wire:click="fechar" class="px-4 py-2 border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-100">
                    Cancelar
                </button>
                <button wire:click="transmitir"
                        class="px-5 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 disabled:opacity-50"
                        wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="transmitir">Transmitir Agora</span>
                    <span wire:loading wire:target="transmitir">Enviando...</span>
                </button>
            </div>

            @else
            {{-- Painel de Cancelamento --}}
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-base font-semibold text-red-700">Cancelar NFS-e {{ $nfse->numero_nfse }}</h3>
                <p class="text-xs text-gray-500 mt-0.5">Esta ação cancela a nota junto à prefeitura.</p>
            </div>
            <div class="px-6 py-4 space-y-3">
                <p class="text-xs text-gray-600">
                    NFS-e <strong>{{ $nfse->numero_nfse }}</strong> —
                    {{ $nfse->tomador_razao_social }} —
                    R$ {{ number_format($nfse->valor_servico, 2, ',', '.') }}
                </p>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Motivo do Cancelamento *</label>
                    <textarea wire:model.defer="motivoCancelamento" rows="2"
                              placeholder="Informe o motivo..."
                              class="w-full border-gray-300 rounded-md shadow-sm text-sm @error('motivoCancelamento') border-red-500 @enderror"></textarea>
                    @error('motivoCancelamento') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="px-6 py-3 bg-gray-50 flex justify-end gap-3 rounded-b-lg">
                <button wire:click="fechar" class="px-4 py-2 border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-100">
                    Voltar
                </button>
                <button wire:click="cancelarNfSe"
                        class="px-5 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700 disabled:opacity-50"
                        wire:loading.attr="disabled">
                    <span wire:loading.remove>Confirmar Cancelamento</span>
                    <span wire:loading>Cancelando...</span>
                </button>
            </div>
            @endif
        </div>
    </div>
    @endif
</div>
