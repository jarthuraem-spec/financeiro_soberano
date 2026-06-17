<div>
    {{-- Flash messages --}}
    @if (session('sucesso'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
             class="mb-4 px-4 py-3 rounded bg-green-100 border border-green-400 text-green-800 text-sm">
            {{ session('sucesso') }}
        </div>
    @endif

    {{-- Cabeçalho e filtros --}}
    <div class="bg-white shadow rounded-lg p-4 mb-4">
        <div class="flex flex-col md:flex-row md:items-center gap-3">
            <div class="flex-1">
                <input wire:model.debounce.400ms="busca" type="text"
                       placeholder="Buscar por nome, CPF, CNPJ ou e-mail..."
                       class="w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <select wire:model="tipo" class="border-gray-300 rounded-md shadow-sm text-sm">
                <option value="">Todos os tipos</option>
                <option value="PF">Pessoa Física</option>
                <option value="PJ">Pessoa Jurídica</option>
            </select>

            <select wire:model="ativo" class="border-gray-300 rounded-md shadow-sm text-sm">
                <option value="1">Ativos</option>
                <option value="0">Inativos</option>
                <option value="">Todos</option>
            </select>

            <a href="{{ route('pessoas.create') }}"
               class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 whitespace-nowrap">
                + Nova Pessoa
            </a>
        </div>
    </div>

    {{-- Tabela --}}
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Nome</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">CPF / CNPJ</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">E-mail</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Telefone</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Situação</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($pessoas as $pessoa)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="font-medium text-gray-900">{{ $pessoa->nome }}</div>
                                @if ($pessoa->nome_fantasia)
                                    <div class="text-xs text-gray-400">{{ $pessoa->nome_fantasia }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded-full text-xs font-medium
                                    {{ $pessoa->tipo === 'PJ' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                                    {{ $pessoa->tipo }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-600">{{ $pessoa->documento }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $pessoa->email }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $pessoa->celular ?: $pessoa->telefone }}</td>
                            <td class="px-4 py-3">
                                <button wire:click="toggleAtivo({{ $pessoa->id }})"
                                        class="px-2 py-0.5 rounded-full text-xs font-medium cursor-pointer
                                            {{ $pessoa->ativo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $pessoa->ativo ? 'Ativo' : 'Inativo' }}
                                </button>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('pessoas.edit', $pessoa) }}"
                                   class="text-indigo-600 hover:text-indigo-900 text-xs font-medium">Editar</a>

                                @if ($confirmandoExclusao === $pessoa->id)
                                    <span class="text-xs text-red-600">
                                        Confirmar?
                                        <button wire:click="excluir" class="font-bold hover:underline">Sim</button> /
                                        <button wire:click="cancelarExclusao" class="hover:underline">Não</button>
                                    </span>
                                @else
                                    <button wire:click="confirmarExclusao({{ $pessoa->id }})"
                                            class="text-red-600 hover:text-red-900 text-xs font-medium">Excluir</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-400">
                                Nenhuma pessoa encontrada.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pessoas->hasPages())
            <div class="px-4 py-3 border-t border-gray-200">
                {{ $pessoas->links() }}
            </div>
        @endif
    </div>
</div>
