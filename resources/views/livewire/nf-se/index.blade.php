<div>
    @if (session('sucesso'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
             class="mb-4 px-4 py-3 rounded bg-green-100 border border-green-400 text-green-800 text-sm">
            {{ session('sucesso') }}
        </div>
    @endif
    @if (session('erro'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 8000)"
             class="mb-4 px-4 py-3 rounded bg-red-100 border border-red-400 text-red-800 text-sm">
            {{ session('erro') }}
        </div>
    @endif

    {{-- Cards de resumo --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
        <div class="bg-white shadow rounded-lg p-4">
            <p class="text-xs text-gray-400 uppercase font-medium">Serviços Autorizados (período)</p>
            <p class="text-2xl font-bold text-green-700 mt-1">R$ {{ number_format($totalAutorizadas, 2, ',', '.') }}</p>
        </div>
        <div class="bg-white shadow rounded-lg p-4">
            <p class="text-xs text-gray-400 uppercase font-medium">ISS Total</p>
            <p class="text-2xl font-bold text-indigo-700 mt-1">R$ {{ number_format($totalIss, 2, ',', '.') }}</p>
        </div>
        <div class="bg-white shadow rounded-lg p-4 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-400 uppercase font-medium">Nova NFS-e</p>
                <p class="text-xs text-gray-500 mt-0.5">Criar rascunho e transmitir</p>
            </div>
            <a href="{{ route('nfse.create') }}"
               class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                + Nova
            </a>
        </div>
    </div>

    {{-- Filtros --}}
    <div class="bg-white shadow rounded-lg p-4 mb-4">
        <div class="flex flex-wrap gap-3">
            <input wire:model.debounce.400ms="busca" type="text"
                   placeholder="Buscar discriminação, NFS-e, RPS, tomador..."
                   class="flex-1 min-w-48 border-gray-300 rounded-md shadow-sm text-sm">

            <select wire:model="status" class="border-gray-300 rounded-md shadow-sm text-sm">
                <option value="">Todos os status</option>
                <option value="RASCUNHO">Rascunho</option>
                <option value="ENVIANDO">Enviando</option>
                <option value="AUTORIZADA">Autorizada</option>
                <option value="CANCELADA">Cancelada</option>
                <option value="ERRO">Erro</option>
                <option value="REJEITADA">Rejeitada</option>
            </select>

            <select wire:model="estabelecimentoFiltro" class="border-gray-300 rounded-md shadow-sm text-sm">
                <option value="">Todos os estabelecimentos</option>
                @foreach ($estabelecimentos as $est)
                    <option value="{{ $est->id }}">{{ $est->nome_fantasia ?: $est->razao_social }}</option>
                @endforeach
            </select>

            <div class="flex items-center gap-1">
                <input wire:model="dataInicio" type="date" class="border-gray-300 rounded-md shadow-sm text-sm">
                <span class="text-xs text-gray-400">até</span>
                <input wire:model="dataFim" type="date" class="border-gray-300 rounded-md shadow-sm text-sm">
            </div>
        </div>
    </div>

    {{-- Tabela --}}
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">NFS-e / RPS</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden md:table-cell">Discriminação</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden lg:table-cell">Tomador</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden lg:table-cell">Emissão</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Valor</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase hidden md:table-cell">ISS</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Ações</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse ($nfses as $nfse)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            @if ($nfse->numero_nfse)
                                <div class="font-bold text-indigo-700">NFS-e {{ $nfse->numero_nfse }}</div>
                                @if ($nfse->codigo_verificacao)
                                    <div class="text-xs font-mono text-gray-400">{{ $nfse->codigo_verificacao }}</div>
                                @endif
                            @else
                                <div class="font-medium text-gray-700">RPS {{ $nfse->numero_rps }}/{{ $nfse->serie_rps }}</div>
                            @endif
                            <div class="text-xs text-gray-400">{{ $nfse->estabelecimento ? $nfse->estabelecimento->nome_fantasia ?: $nfse->estabelecimento->razao_social : '—' }}</div>
                        </td>
                        <td class="px-4 py-3 hidden md:table-cell max-w-xs">
                            <div class="text-xs text-gray-700 truncate">{{ $nfse->discriminacao }}</div>
                            <div class="text-xs text-gray-400">LC {{ $nfse->item_lista_servico }}</div>
                        </td>
                        <td class="px-4 py-3 hidden lg:table-cell text-xs text-gray-700">
                            {{ $nfse->tomador_razao_social ?: '—' }}
                            @if ($nfse->tomador_cpf_cnpj)
                                <div class="text-gray-400 font-mono">{{ $nfse->tomador_cpf_cnpj }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 hidden lg:table-cell text-xs text-gray-600 whitespace-nowrap">
                            {{ $nfse->data_emissao->format('d/m/Y') }}
                        </td>
                        <td class="px-4 py-3 text-right font-mono text-xs">
                            R$ {{ number_format($nfse->valor_servico, 2, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 text-right font-mono text-xs hidden md:table-cell text-indigo-700">
                            R$ {{ number_format($nfse->valor_iss, 2, ',', '.') }}
                            <div class="text-gray-400">{{ number_format($nfse->aliquota_iss_percent, 2) }}%</div>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium
                                bg-{{ $nfse->cor_status }}-100 text-{{ $nfse->cor_status }}-700">
                                {{ $nfse->label_status }}
                            </span>
                            @if ($nfse->status === 'ERRO' && $nfse->mensagem_retorno)
                                <p class="text-xs text-red-500 mt-0.5">{{ Str::limit($nfse->mensagem_retorno, 50) }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap text-xs">
                            {{-- Transmitir --}}
                            @if (in_array($nfse->status, ['RASCUNHO', 'ERRO']))
                                <button wire:click="$emit('abrirTransmissao', {{ $nfse->id }})"
                                        class="text-indigo-600 hover:text-indigo-900 font-semibold mr-2">
                                    Transmitir
                                </button>
                            @endif

                            {{-- Cancelar --}}
                            @if ($nfse->status === 'AUTORIZADA')
                                <button wire:click="$emit('abrirCancelamento', {{ $nfse->id }})"
                                        class="text-orange-500 hover:text-orange-800 font-medium mr-2">
                                    Cancelar
                                </button>
                            @endif

                            {{-- Editar --}}
                            @if (in_array($nfse->status, ['RASCUNHO', 'ERRO']))
                                <a href="{{ route('nfse.edit', $nfse) }}"
                                   class="text-blue-600 hover:text-blue-900 font-medium mr-2">Editar</a>
                            @endif

                            {{-- XML --}}
                            @if ($nfse->xml_retorno)
                                <a href="{{ route('nfse.xml', $nfse) }}"
                                   class="text-gray-500 hover:text-gray-800 mr-2">XML</a>
                            @endif

                            {{-- Excluir --}}
                            @if ($confirmandoExclusao === $nfse->id)
                                <span class="text-red-600">
                                    Excluir?
                                    <button wire:click="excluir" class="font-bold hover:underline">Sim</button> /
                                    <button wire:click="cancelarExclusao" class="hover:underline">Não</button>
                                </span>
                            @elseif (!in_array($nfse->status, ['AUTORIZADA']))
                                <button wire:click="confirmarExclusao({{ $nfse->id }})"
                                        class="text-red-400 hover:text-red-700">Excluir</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-10 text-center text-gray-400">
                            Nenhuma NFS-e encontrada.
                            <a href="{{ route('nfse.create') }}" class="text-indigo-600 hover:underline ml-1">Criar agora</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Modal de transmissão/cancelamento --}}
    @livewire('nf-se.transmitir')
</div>
