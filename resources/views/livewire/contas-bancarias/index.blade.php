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
                       placeholder="Buscar por nome da conta, banco ou número..."
                       class="w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <select wire:model="estabelecimentoFiltro" class="border-gray-300 rounded-md shadow-sm text-sm">
                <option value="">Todos os estabelecimentos</option>
                @foreach ($estabelecimentos as $est)
                    <option value="{{ $est->id }}">{{ $est->nome_fantasia ?: $est->razao_social }}</option>
                @endforeach
            </select>

            <select wire:model="ativo" class="border-gray-300 rounded-md shadow-sm text-sm">
                <option value="1">Ativas</option>
                <option value="0">Inativas</option>
                <option value="">Todas</option>
            </select>

            <a href="{{ route('contas-bancarias.create') }}"
               class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 whitespace-nowrap">
                + Nova Conta
            </a>
        </div>
    </div>

    {{-- Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        @forelse ($contas as $conta)
            <div class="bg-white shadow rounded-lg overflow-hidden {{ !$conta->ativo ? 'opacity-60' : '' }}">

                {{-- Cabeçalho com banco e saldo --}}
                <div class="px-5 py-4 bg-gradient-to-r from-indigo-600 to-indigo-700 text-white">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs text-indigo-200 uppercase tracking-wide font-medium">{{ $conta->codigo_banco }} · {{ $conta->nome_banco }}</p>
                            <h3 class="text-base font-bold mt-0.5">{{ $conta->nome_conta }}</h3>
                        </div>
                        <span class="px-2 py-0.5 rounded text-xs font-medium bg-white bg-opacity-20 text-white">
                            {{ $conta->label_tipo_conta }}
                        </span>
                    </div>
                    <div class="mt-3 text-2xl font-bold tracking-wide">
                        R$ {{ number_format($conta->saldo_inicial, 2, ',', '.') }}
                        <span class="text-xs font-normal text-indigo-200 ml-1">saldo inicial</span>
                    </div>
                </div>

                {{-- Dados da conta --}}
                <div class="px-5 py-3 space-y-1.5 text-sm">
                    <div class="flex justify-between text-gray-600">
                        <span class="text-gray-400 text-xs">Agência</span>
                        <span class="font-mono text-xs">{{ $conta->agencia_formatada }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span class="text-gray-400 text-xs">Conta</span>
                        <span class="font-mono text-xs font-medium">{{ $conta->conta_formatada }}</span>
                    </div>
                    @if ($conta->estabelecimento)
                        <div class="flex justify-between text-gray-600">
                            <span class="text-gray-400 text-xs">Estabelecimento</span>
                            <span class="text-xs truncate max-w-xs">{{ $conta->estabelecimento->nome_exibicao }}</span>
                        </div>
                    @endif
                    @if ($conta->pix_chave)
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400 text-xs">PIX ({{ $conta->label_pix_tipo }})</span>
                            <span class="text-xs font-mono text-green-700 truncate max-w-xs">{{ $conta->pix_chave }}</span>
                        </div>
                    @endif
                    @if ($conta->convenio)
                        <div class="flex justify-between">
                            <span class="text-gray-400 text-xs">Convênio/Carteira</span>
                            <span class="text-xs font-mono">{{ $conta->convenio }} / {{ $conta->carteira }}</span>
                        </div>
                    @endif
                </div>

                {{-- Rodapé --}}
                <div class="px-5 py-3 bg-gray-50 border-t border-gray-100 flex justify-between items-center">
                    <button wire:click="toggleAtivo({{ $conta->id }})"
                            class="px-2 py-0.5 rounded-full text-xs font-medium cursor-pointer
                                {{ $conta->ativo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $conta->ativo ? 'Ativa' : 'Inativa' }}
                    </button>
                    <div class="flex items-center gap-3 text-xs">
                        <a href="{{ route('contas-bancarias.edit', $conta) }}"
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
                    </div>
                </div>
            </div>
        @empty
            <div class="md:col-span-2 xl:col-span-3 bg-white shadow rounded-lg px-4 py-10 text-center text-gray-400">
                Nenhuma conta bancária cadastrada.
                <a href="{{ route('contas-bancarias.create') }}" class="text-indigo-600 hover:underline ml-1">Cadastrar agora</a>
            </div>
        @endforelse
    </div>
</div>
