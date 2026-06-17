<div>
    {{-- Flash messages --}}
    @if (session('sucesso'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
             class="mb-4 px-4 py-3 rounded bg-green-100 border border-green-400 text-green-800 text-sm">
            {{ session('sucesso') }}
        </div>
    @endif
    @if (session('erro'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
             class="mb-4 px-4 py-3 rounded bg-red-100 border border-red-400 text-red-800 text-sm">
            {{ session('erro') }}
        </div>
    @endif

    {{-- Barra de ferramentas --}}
    <div class="bg-white shadow rounded-lg p-4 mb-4">
        <div class="flex flex-col md:flex-row md:items-center gap-3">
            <div class="flex-1">
                <input wire:model.debounce.400ms="busca" type="text"
                       placeholder="Buscar por código ou nome..."
                       class="w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                <input type="checkbox" wire:model="mostrarInativos" class="rounded text-indigo-600">
                Mostrar inativas
            </label>
            <div class="flex gap-2">
                <button wire:click="expandirTudo"
                        class="px-3 py-2 text-xs border border-gray-300 rounded-md hover:bg-gray-50 text-gray-600">
                    Expandir tudo
                </button>
                <button wire:click="recolherTudo"
                        class="px-3 py-2 text-xs border border-gray-300 rounded-md hover:bg-gray-50 text-gray-600">
                    Recolher tudo
                </button>
                <a href="{{ route('plano-contas.create') }}"
                   class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 whitespace-nowrap">
                    + Nova Conta
                </a>
            </div>
        </div>
    </div>

    {{-- Árvore de contas --}}
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Código / Nome</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider w-36">Tipo</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider w-28">Natureza</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider w-24">Lançamento</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider w-20">Situação</th>
                    <th class="px-4 py-3 w-40"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($arvore as $conta)
                    @include('livewire.plano-contas._linha', ['conta' => $conta, 'expandidos' => $expandidos, 'confirmandoExclusao' => $confirmandoExclusao])
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-400">
                            Nenhuma conta encontrada. <a href="{{ route('plano-contas.create') }}" class="text-indigo-600 hover:underline">Criar conta</a> ou <a href="{{ route('plano-contas.seed') }}" class="text-indigo-600 hover:underline">importar plano padrão</a>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
