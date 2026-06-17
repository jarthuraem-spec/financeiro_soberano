<div>
    @if (session('sucesso'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
             class="mb-4 px-4 py-3 rounded bg-green-100 border border-green-400 text-green-800 text-sm">
            {{ session('sucesso') }}
        </div>
    @endif

    {{-- Filtros --}}
    <div class="bg-white shadow rounded-lg p-4 mb-4">
        <div class="flex flex-col md:flex-row md:items-center gap-3">
            <div class="flex-1">
                <input wire:model.debounce.400ms="busca" type="text"
                       placeholder="Buscar por razão social, nome fantasia ou CNPJ..."
                       class="w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <select wire:model="prefeitura" class="border-gray-300 rounded-md shadow-sm text-sm">
                <option value="">Todas as prefeituras</option>
                <option value="SAO_PAULO">São Paulo</option>
                <option value="GUARULHOS">Guarulhos</option>
                <option value="OUTRA">Outra</option>
            </select>

            <select wire:model="ativo" class="border-gray-300 rounded-md shadow-sm text-sm">
                <option value="1">Ativos</option>
                <option value="0">Inativos</option>
                <option value="">Todos</option>
            </select>

            <a href="{{ route('estabelecimentos.create') }}"
               class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 whitespace-nowrap">
                + Novo Estabelecimento
            </a>
        </div>
    </div>

    {{-- Cards grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        @forelse ($estabelecimentos as $est)
            <div class="bg-white shadow rounded-lg overflow-hidden {{ !$est->ativo ? 'opacity-60' : '' }}">
                {{-- Header do card --}}
                <div class="px-5 py-4 border-b border-gray-100 flex items-start justify-between gap-3">
                    <div class="flex-1 min-w-0">
                        <h3 class="font-semibold text-gray-800 truncate text-sm">{{ $est->razao_social }}</h3>
                        @if ($est->nome_fantasia)
                            <p class="text-xs text-gray-400 truncate">{{ $est->nome_fantasia }}</p>
                        @endif
                    </div>
                    <button wire:click="toggleAtivo({{ $est->id }})"
                            class="flex-shrink-0 px-2 py-0.5 rounded-full text-xs font-medium cursor-pointer
                                {{ $est->ativo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $est->ativo ? 'Ativo' : 'Inativo' }}
                    </button>
                </div>

                {{-- Corpo do card --}}
                <div class="px-5 py-3 space-y-2 text-sm text-gray-600">
                    <div class="flex gap-2">
                        <span class="text-gray-400 w-16 flex-shrink-0 text-xs">CNPJ</span>
                        <span class="font-mono text-xs">{{ $est->cnpj }}</span>
                    </div>
                    @if ($est->im)
                        <div class="flex gap-2">
                            <span class="text-gray-400 w-16 flex-shrink-0 text-xs">I.M.</span>
                            <span class="text-xs">{{ $est->im }}</span>
                        </div>
                    @endif
                    <div class="flex gap-2">
                        <span class="text-gray-400 w-16 flex-shrink-0 text-xs">Regime</span>
                        <span class="text-xs font-medium">{{ $est->label_regime }}</span>
                    </div>
                    <div class="flex gap-2">
                        <span class="text-gray-400 w-16 flex-shrink-0 text-xs">Prefeitura</span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-indigo-50 text-indigo-700">
                            {{ $est->label_prefeitura }}
                        </span>
                    </div>
                    @if ($est->codigo_servico)
                        <div class="flex gap-2">
                            <span class="text-gray-400 w-16 flex-shrink-0 text-xs">Serviço</span>
                            <span class="text-xs font-mono">{{ $est->codigo_servico }}</span>
                        </div>
                    @endif
                    <div class="flex gap-2">
                        <span class="text-gray-400 w-16 flex-shrink-0 text-xs">ISS</span>
                        <span class="text-xs">{{ number_format($est->aliquota_iss, 2, ',', '.') }}%</span>
                    </div>
                    @if ($est->cidade)
                        <div class="flex gap-2">
                            <span class="text-gray-400 w-16 flex-shrink-0 text-xs">Cidade</span>
                            <span class="text-xs">{{ $est->cidade }}/{{ $est->uf }}</span>
                        </div>
                    @endif
                </div>

                {{-- Rodapé do card --}}
                <div class="px-5 py-3 bg-gray-50 border-t border-gray-100 flex justify-between items-center">
                    <div class="flex gap-1">
                        @if ($est->optante_simples)
                            <span class="px-1.5 py-0.5 rounded text-xs bg-green-50 text-green-700">SN</span>
                        @endif
                        @if ($est->login_prefeitura)
                            <span class="px-1.5 py-0.5 rounded text-xs bg-blue-50 text-blue-700" title="Credenciais configuradas">🔑</span>
                        @endif
                    </div>
                    <div class="flex items-center gap-3 text-xs">
                        <a href="{{ route('estabelecimentos.edit', $est) }}"
                           class="text-indigo-600 hover:text-indigo-900 font-medium">Editar</a>

                        @if ($confirmandoExclusao === $est->id)
                            <span class="text-red-600">
                                Confirmar?
                                <button wire:click="excluir" class="font-bold hover:underline">Sim</button> /
                                <button wire:click="cancelarExclusao" class="hover:underline">Não</button>
                            </span>
                        @else
                            <button wire:click="confirmarExclusao({{ $est->id }})"
                                    class="text-red-500 hover:text-red-800">Excluir</button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="md:col-span-2 xl:col-span-3 bg-white shadow rounded-lg px-4 py-10 text-center text-gray-400">
                Nenhum estabelecimento cadastrado.
                <a href="{{ route('estabelecimentos.create') }}" class="text-indigo-600 hover:underline ml-1">Cadastrar agora</a>
            </div>
        @endforelse
    </div>

    @if ($estabelecimentos->hasPages())
        <div class="mt-4">
            {{ $estabelecimentos->links() }}
        </div>
    @endif
</div>
