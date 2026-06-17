<div>
    {{-- Flash --}}
    @if (session('sucesso'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
             class="mb-4 px-4 py-3 rounded bg-green-100 border border-green-400 text-green-800 text-sm">
            {{ session('sucesso') }}
        </div>
    @endif

    {{-- Cards de resumo --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
        <div class="bg-white shadow rounded-lg p-4">
            <p class="text-xs text-gray-400 uppercase font-medium">A Pagar</p>
            <p class="text-xl font-bold text-red-600 mt-1">R$ {{ number_format($totalPagar, 2, ',', '.') }}</p>
        </div>
        <div class="bg-white shadow rounded-lg p-4">
            <p class="text-xs text-gray-400 uppercase font-medium">A Receber</p>
            <p class="text-xl font-bold text-green-600 mt-1">R$ {{ number_format($totalReceber, 2, ',', '.') }}</p>
        </div>
        <div class="bg-white shadow rounded-lg p-4">
            <p class="text-xs text-gray-400 uppercase font-medium">Vencidos</p>
            <p class="text-xl font-bold text-orange-600 mt-1">R$ {{ number_format($totalVencidos, 2, ',', '.') }}</p>
        </div>
        <div class="bg-white shadow rounded-lg p-4">
            <p class="text-xs text-gray-400 uppercase font-medium">Pagos (período)</p>
            <p class="text-xl font-bold text-indigo-600 mt-1">R$ {{ number_format($totalPagos, 2, ',', '.') }}</p>
        </div>
    </div>

    {{-- Filtros --}}
    <div class="bg-white shadow rounded-lg p-4 mb-4">
        <div class="flex flex-wrap gap-3">
            <input wire:model.debounce.400ms="busca" type="text"
                   placeholder="Buscar descrição, documento, pessoa..."
                   class="flex-1 min-w-48 border-gray-300 rounded-md shadow-sm text-sm">

            <select wire:model="tipo" class="border-gray-300 rounded-md shadow-sm text-sm">
                <option value="">Pagar + Receber</option>
                <option value="PAGAR">A Pagar</option>
                <option value="RECEBER">A Receber</option>
            </select>

            <select wire:model="status" class="border-gray-300 rounded-md shadow-sm text-sm">
                <option value="">Todos os status</option>
                <option value="ABERTO">Aberto</option>
                <option value="PARCIAL">Parcial</option>
                <option value="VENCIDO">Vencido</option>
                <option value="PAGO">Pago</option>
                <option value="CANCELADO">Cancelado</option>
            </select>

            <select wire:model="estabelecimentoFiltro" class="border-gray-300 rounded-md shadow-sm text-sm">
                <option value="">Todos estabelecimentos</option>
                @foreach ($estabelecimentos as $est)
                    <option value="{{ $est->id }}">{{ $est->nome_fantasia ?: $est->razao_social }}</option>
                @endforeach
            </select>

            <div class="flex items-center gap-1 text-sm text-gray-600">
                <span class="text-xs">Venc:</span>
                <input wire:model="dataInicio" type="date" class="border-gray-300 rounded-md shadow-sm text-sm">
                <span class="text-xs">até</span>
                <input wire:model="dataFim" type="date" class="border-gray-300 rounded-md shadow-sm text-sm">
            </div>

            <a href="{{ route('titulos.create') }}"
               class="ml-auto inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 whitespace-nowrap">
                + Novo Título
            </a>
        </div>
    </div>

    {{-- Tabela --}}
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tipo</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Descrição</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden md:table-cell">Pessoa</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden lg:table-cell">Vencimento</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Valor</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase hidden md:table-cell">Saldo</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Ações</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse ($titulos as $titulo)
                    @php
                        $colors = ['ABERTO'=>'blue','PAGO'=>'green','PARCIAL'=>'yellow','VENCIDO'=>'red','CANCELADO'=>'gray'];
                        $cor = $colors[$titulo->status] ?? 'gray';
                        $vencido = $titulo->status === 'VENCIDO';
                    @endphp
                    <tr class="{{ $vencido ? 'bg-red-50' : '' }} hover:bg-gray-50">
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="inline-block px-2 py-0.5 rounded text-xs font-bold
                                {{ $titulo->tipo === 'PAGAR' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                {{ $titulo->tipo === 'PAGAR' ? 'PAGAR' : 'RECEBER' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-gray-900">{{ $titulo->descricao }}</div>
                            @if ($titulo->numero_documento)
                                <div class="text-xs text-gray-400">Doc: {{ $titulo->numero_documento }}</div>
                            @endif
                            @if ($titulo->eh_parcelado)
                                <div class="text-xs text-indigo-500">Parcela {{ $titulo->label_parcela }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 hidden md:table-cell text-gray-600 text-xs">
                            {{ $titulo->pessoa ? $titulo->pessoa->nome_exibicao : '—' }}
                        </td>
                        <td class="px-4 py-3 hidden lg:table-cell whitespace-nowrap {{ $vencido ? 'text-red-600 font-semibold' : 'text-gray-600' }} text-xs">
                            {{ $titulo->data_vencimento->format('d/m/Y') }}
                        </td>
                        <td class="px-4 py-3 text-right font-mono text-xs">
                            R$ {{ number_format($titulo->valor_original, 2, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 text-right font-mono text-xs hidden md:table-cell">
                            @if ($titulo->status !== 'PAGO' && $titulo->status !== 'CANCELADO')
                                <span class="{{ $titulo->saldo > 0 ? 'text-red-600' : 'text-green-600' }}">
                                    R$ {{ number_format($titulo->saldo, 2, ',', '.') }}
                                </span>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium
                                bg-{{ $cor }}-100 text-{{ $cor }}-700">
                                {{ $titulo->label_status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            @if (in_array($titulo->status, ['ABERTO','PARCIAL','VENCIDO']))
                                <button wire:click="$emit('abrirPagamento', {{ $titulo->id }})"
                                        class="text-xs text-green-600 hover:text-green-900 font-medium mr-2">
                                    Baixar
                                </button>
                            @endif
                            @if ($titulo->status !== 'CANCELADO')
                                <a href="{{ route('titulos.edit', $titulo) }}"
                                   class="text-xs text-indigo-600 hover:text-indigo-900 font-medium mr-2">Editar</a>
                            @endif

                            @if ($confirmandoExclusao === $titulo->id)
                                <span class="text-xs text-red-600">
                                    Excluir?
                                    <button wire:click="excluir" class="font-bold hover:underline">Sim</button> /
                                    <button wire:click="cancelarAcao" class="hover:underline">Não</button>
                                </span>
                            @elseif ($tituloCancelando === $titulo->id)
                                <span class="text-xs text-orange-600">
                                    Cancelar?
                                    <button wire:click="cancelarTitulo" class="font-bold hover:underline">Sim</button> /
                                    <button wire:click="cancelarAcao" class="hover:underline">Não</button>
                                </span>
                            @else
                                @if (in_array($titulo->status, ['ABERTO','PARCIAL','VENCIDO']))
                                    <button wire:click="confirmarCancelamento({{ $titulo->id }})"
                                            class="text-xs text-orange-500 hover:text-orange-700 mr-2">Cancelar</button>
                                @endif
                                <button wire:click="confirmarExclusao({{ $titulo->id }})"
                                        class="text-xs text-red-500 hover:text-red-800">Excluir</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-10 text-center text-gray-400">
                            Nenhum título encontrado.
                            <a href="{{ route('titulos.create') }}" class="text-indigo-600 hover:underline ml-1">Criar agora</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Modal de baixa (renderizado pelo componente Pagar) --}}
    @livewire('titulos.pagar')
</div>
