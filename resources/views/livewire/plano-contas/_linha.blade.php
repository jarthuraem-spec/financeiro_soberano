@php
    $temFilhos = count($conta->_filhos) > 0;
    $expandido = in_array($conta->id, $expandidos);
    $indent    = ($conta->nivel - 1) * 20;

    $corTipo = [
        'ATIVO'      => 'bg-blue-100 text-blue-800',
        'PASSIVO'    => 'bg-red-100 text-red-800',
        'PATRIMONIO' => 'bg-purple-100 text-purple-800',
        'RECEITA'    => 'bg-green-100 text-green-800',
        'DESPESA'    => 'bg-orange-100 text-orange-800',
        'CUSTO'      => 'bg-yellow-100 text-yellow-800',
    ][$conta->tipo] ?? 'bg-gray-100 text-gray-800';
@endphp

<tr class="hover:bg-gray-50 {{ !$conta->ativo ? 'opacity-50' : '' }}">
    <td class="px-4 py-2">
        <div class="flex items-center" style="padding-left: {{ $indent }}px">
            @if ($temFilhos)
                <button wire:click="toggleExpandir({{ $conta->id }})"
                        class="mr-2 w-5 h-5 flex items-center justify-center text-gray-400 hover:text-gray-700 flex-shrink-0">
                    @if ($expandido)
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    @else
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    @endif
                </button>
            @else
                <span class="mr-2 w-5 h-5 flex-shrink-0"></span>
            @endif

            <span class="font-mono text-xs text-gray-400 mr-2 w-24 flex-shrink-0">{{ $conta->codigo }}</span>
            <span class="{{ $conta->nivel === 1 ? 'font-semibold text-gray-800' : ($conta->nivel === 2 ? 'font-medium text-gray-700' : 'text-gray-600') }}">
                {{ $conta->nome }}
            </span>
        </div>
    </td>
    <td class="px-4 py-2">
        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $corTipo }}">
            {{ $conta->label_tipo }}
        </span>
    </td>
    <td class="px-4 py-2 text-xs text-gray-500">
        {{ $conta->natureza === 'DEVEDORA' ? 'Devedora (D)' : 'Credora (C)' }}
    </td>
    <td class="px-4 py-2 text-center">
        @if ($conta->aceita_lancamento)
            <span class="text-green-600 text-xs font-medium">Sim</span>
        @else
            <span class="text-gray-300 text-xs">—</span>
        @endif
    </td>
    <td class="px-4 py-2">
        <button wire:click="toggleAtivo({{ $conta->id }})"
                class="px-2 py-0.5 rounded-full text-xs font-medium cursor-pointer
                    {{ $conta->ativo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
            {{ $conta->ativo ? 'Ativa' : 'Inativa' }}
        </button>
    </td>
    <td class="px-4 py-2 text-right text-xs space-x-2 whitespace-nowrap">
        <a href="{{ route('plano-contas.create', ['parentId' => $conta->id]) }}"
           class="text-gray-500 hover:text-indigo-600" title="Adicionar sub-conta">+ Sub</a>
        <a href="{{ route('plano-contas.edit', $conta) }}"
           class="text-indigo-600 hover:text-indigo-900 font-medium">Editar</a>

        @if ($confirmandoExclusao === $conta->id)
            <span class="text-red-600">
                Confirmar?
                <button wire:click="excluir" class="font-bold hover:underline">Sim</button> /
                <button wire:click="cancelarExclusao" class="hover:underline">Não</button>
            </span>
        @else
            <button wire:click="confirmarExclusao({{ $conta->id }})"
                    class="text-red-500 hover:text-red-800">Excluir</button>
        @endif
    </td>
</tr>

@if ($temFilhos && $expandido)
    @foreach ($conta->_filhos as $filho)
        @include('livewire.plano-contas._linha', ['conta' => $filho, 'expandidos' => $expandidos, 'confirmandoExclusao' => $confirmandoExclusao])
    @endforeach
@endif
