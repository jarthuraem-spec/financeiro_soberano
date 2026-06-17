<div>
    @if (session('sucesso'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
             class="mb-4 px-4 py-3 rounded bg-green-100 border border-green-400 text-green-800 text-sm">
            {{ session('sucesso') }}
        </div>
    @endif

    {{-- Painel de envio --}}
    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <h3 class="text-base font-semibold text-gray-800 mb-4">Enviar Novo Arquivo</h3>
        @livewire('upload-sped.enviar')
    </div>

    {{-- Filtros do histórico --}}
    <div class="bg-white shadow rounded-lg p-4 mb-4">
        <div class="flex flex-wrap gap-3 items-center">
            <h3 class="text-sm font-semibold text-gray-600 mr-2">Histórico de Uploads</h3>

            <select wire:model="tipo" class="border-gray-300 rounded-md shadow-sm text-sm">
                <option value="">Todos os tipos</option>
                @foreach (\App\Models\UploadSped::$labelTipo as $key => $label)
                    <option value="{{ $key }}">{{ $key }}</option>
                @endforeach
            </select>

            <select wire:model="status" class="border-gray-300 rounded-md shadow-sm text-sm">
                <option value="">Todos os status</option>
                <option value="AGUARDANDO">Aguardando</option>
                <option value="PROCESSANDO">Processando</option>
                <option value="PROCESSADO">Processado</option>
                <option value="ERRO">Erro</option>
            </select>

            <select wire:model="estabelecimentoFiltro" class="border-gray-300 rounded-md shadow-sm text-sm">
                <option value="">Todos estabelecimentos</option>
                @foreach ($estabelecimentos as $est)
                    <option value="{{ $est->id }}">{{ $est->nome_fantasia ?: $est->razao_social }}</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Tabela de histórico --}}
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Arquivo</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden md:table-cell">Tipo</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden lg:table-cell">Empresa / CNPJ</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden lg:table-cell">Período</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden xl:table-cell">Linhas</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Ações</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse ($uploads as $upload)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <div class="font-medium text-gray-900 text-xs max-w-xs truncate" title="{{ $upload->nome_arquivo_original }}">
                                {{ $upload->nome_arquivo_original }}
                            </div>
                            <div class="text-xs text-gray-400 mt-0.5">
                                {{ $upload->tamanho_formatado }}
                                · Enviado {{ $upload->created_at->format('d/m/Y H:i') }}
                                @if ($upload->estabelecimento)
                                    · {{ $upload->estabelecimento->nome_fantasia ?: $upload->estabelecimento->razao_social }}
                                @endif
                            </div>
                            @if ($upload->observacoes)
                                <div class="text-xs text-gray-400 italic">{{ $upload->observacoes }}</div>
                            @endif
                        </td>

                        <td class="px-4 py-3 hidden md:table-cell">
                            <span class="inline-block px-2 py-0.5 rounded text-xs font-semibold bg-indigo-100 text-indigo-700">
                                {{ $upload->tipo }}
                            </span>
                            @if ($upload->versao_leiaute)
                                <div class="text-xs text-gray-400 mt-0.5">v{{ $upload->versao_leiaute }}</div>
                            @endif
                        </td>

                        <td class="px-4 py-3 hidden lg:table-cell text-xs">
                            @if ($upload->nome_empresa)
                                <div class="font-medium text-gray-800 truncate max-w-xs">{{ $upload->nome_empresa }}</div>
                            @endif
                            @if ($upload->cnpj_arquivo)
                                <div class="font-mono text-gray-500">{{ $upload->cnpj_arquivo }}</div>
                            @endif
                        </td>

                        <td class="px-4 py-3 hidden lg:table-cell text-xs text-gray-600">
                            {{ $upload->periodo_formatado }}
                        </td>

                        <td class="px-4 py-3 hidden xl:table-cell text-xs text-gray-600 font-mono text-right">
                            {{ $upload->total_linhas > 0 ? number_format($upload->total_linhas) : '—' }}
                        </td>

                        <td class="px-4 py-3 text-center">
                            <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium
                                bg-{{ $upload->cor_status }}-100 text-{{ $upload->cor_status }}-700">
                                {{ ucfirst(strtolower($upload->status)) }}
                            </span>
                            @if ($upload->status === 'ERRO' && $upload->mensagem_erro)
                                <p class="text-xs text-red-500 mt-0.5 max-w-xs">{{ Str::limit($upload->mensagem_erro, 60) }}</p>
                            @endif
                        </td>

                        <td class="px-4 py-3 text-right whitespace-nowrap text-xs">
                            {{-- Download --}}
                            <a href="{{ route('upload-sped.download', $upload) }}"
                               class="text-indigo-600 hover:text-indigo-900 font-medium mr-2">Download</a>

                            {{-- Reprocessar (se erro) --}}
                            @if ($upload->status === 'ERRO')
                                <button wire:click="reprocessar({{ $upload->id }})"
                                        class="text-yellow-600 hover:text-yellow-900 font-medium mr-2">Reprocessar</button>
                            @endif

                            {{-- Excluir --}}
                            @if ($confirmandoExclusao === $upload->id)
                                <span class="text-red-600">
                                    Excluir?
                                    <button wire:click="excluir" class="font-bold hover:underline">Sim</button> /
                                    <button wire:click="cancelarExclusao" class="hover:underline">Não</button>
                                </span>
                            @else
                                <button wire:click="confirmarExclusao({{ $upload->id }})"
                                        class="text-red-500 hover:text-red-800">Excluir</button>
                            @endif
                        </td>
                    </tr>

                    {{-- Linha de detalhe do cabeçalho (expansível) --}}
                    @if ($upload->cabecalho_json && count($upload->cabecalho_json) > 0)
                        <tr class="bg-gray-50" x-data="{ open: false }">
                            <td colspan="7" class="px-4 py-1 text-xs">
                                <button @click="open = !open" class="text-gray-400 hover:text-gray-700 flex items-center gap-1">
                                    <svg :class="open ? 'rotate-90' : ''" class="w-3 h-3 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M7.293 4.707a1 1 0 011.414 0L15.414 11.4a1 1 0 010 1.414l-6.707 6.707a1 1 0 01-1.414-1.414L13.586 12 7.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                    </svg>
                                    Campos do registro 0000
                                </button>
                                <div x-show="open" x-cloak class="mt-1 font-mono text-gray-500 text-xs break-all">
                                    |{{ implode('|', $upload->cabecalho_json) }}|
                                </div>
                            </td>
                        </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-gray-400">
                            Nenhum arquivo enviado ainda. Use o formulário acima para fazer o primeiro upload.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
