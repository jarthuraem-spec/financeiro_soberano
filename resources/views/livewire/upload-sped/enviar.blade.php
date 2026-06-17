<div>
    <form wire:submit.prevent="enviar" class="space-y-5">

        {{-- Área de drop / seleção de arquivo --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Arquivo SPED / MANAD *</label>

            <label for="arquivo-input"
                   class="flex flex-col items-center justify-center w-full h-36 border-2 border-dashed rounded-lg cursor-pointer
                          {{ $arquivo ? 'border-indigo-400 bg-indigo-50' : 'border-gray-300 bg-gray-50 hover:bg-gray-100' }}">
                <div class="flex flex-col items-center justify-center py-4 text-center">
                    @if ($arquivo)
                        <svg class="w-8 h-8 text-indigo-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-sm font-medium text-indigo-700">{{ $arquivo->getClientOriginalName() }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">{{ number_format($arquivo->getSize() / 1024, 1) }} KB</p>
                    @else
                        <svg class="w-8 h-8 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                        <p class="text-sm text-gray-600">Clique para selecionar ou arraste o arquivo</p>
                        <p class="text-xs text-gray-400 mt-1">.txt, .zip, .gz — até 100 MB</p>
                    @endif
                </div>
                <input id="arquivo-input" wire:model="arquivo" type="file"
                       accept=".txt,.zip,.gz,.sped" class="hidden">
            </label>

            <div wire:loading wire:target="arquivo" class="mt-2 flex items-center gap-2 text-xs text-indigo-600">
                <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.4 0 0 5.4 0 12h4z"/>
                </svg>
                Carregando arquivo...
            </div>

            @error('arquivo') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        {{-- Preview do cabeçalho --}}
        @if ($preview)
            <div class="{{ $preview['ok'] ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200' }} border rounded-lg p-4 text-sm">
                @if ($preview['ok'])
                    <p class="font-semibold text-green-800 mb-2">
                        Cabeçalho lido com sucesso
                        @if (!empty($preview['aviso'])) <span class="text-xs font-normal text-yellow-700"> — {{ $preview['aviso'] }}</span> @endif
                    </p>
                    <dl class="grid grid-cols-2 md:grid-cols-3 gap-x-4 gap-y-1 text-xs">
                        <div><dt class="text-gray-400">Tipo detectado</dt><dd class="font-medium">{{ \App\Models\UploadSped::$labelTipo[$preview['tipo']] ?? $preview['tipo'] }}</dd></div>
                        @if ($preview['versao_leiaute']) <div><dt class="text-gray-400">Versão</dt><dd>{{ $preview['versao_leiaute'] }}</dd></div> @endif
                        @if ($preview['cnpj']) <div><dt class="text-gray-400">CNPJ</dt><dd class="font-mono">{{ $preview['cnpj'] }}</dd></div> @endif
                        @if ($preview['nome_empresa']) <div class="col-span-2"><dt class="text-gray-400">Empresa</dt><dd>{{ $preview['nome_empresa'] }}</dd></div> @endif
                        @if ($preview['periodo_inicio']) <div><dt class="text-gray-400">Início</dt><dd>{{ \Carbon\Carbon::parse($preview['periodo_inicio'])->format('d/m/Y') }}</dd></div> @endif
                        @if ($preview['periodo_fim'])   <div><dt class="text-gray-400">Fim</dt><dd>{{ \Carbon\Carbon::parse($preview['periodo_fim'])->format('d/m/Y') }}</dd></div> @endif
                        <div><dt class="text-gray-400">Total de linhas</dt><dd>{{ number_format($preview['total_linhas']) }}</dd></div>
                    </dl>
                @else
                    <p class="text-red-700 font-medium">Aviso ao ler cabeçalho</p>
                    <p class="text-red-600 text-xs mt-1">{{ $preview['mensagem'] }}</p>
                    <p class="text-gray-500 text-xs mt-1">O arquivo será armazenado mesmo assim. Você pode ajustar o tipo manualmente abaixo.</p>
                @endif
            </div>
        @endif

        {{-- Metadados manuais --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de Arquivo *</label>
                <select wire:model="tipo" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                    @foreach ($labelTipos as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
                <p class="mt-0.5 text-xs text-gray-400">Preenchido automaticamente se o cabeçalho for reconhecido.</p>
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

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Observações</label>
                <input wire:model.defer="observacoes" type="text"
                       placeholder="Referência, competência, responsável pelo envio..."
                       class="w-full border-gray-300 rounded-md shadow-sm text-sm">
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit"
                    class="px-6 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 disabled:opacity-50"
                    wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="enviar">Enviar Arquivo</span>
                <span wire:loading wire:target="enviar">Enviando...</span>
            </button>
        </div>
    </form>
</div>
