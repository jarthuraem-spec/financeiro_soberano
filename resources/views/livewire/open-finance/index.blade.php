<div class="space-y-5">

    @if (session('sucesso'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)"
             class="px-4 py-3 rounded bg-green-100 border border-green-400 text-green-800 text-sm">
            {{ session('sucesso') }}
        </div>
    @endif
    @if (session('erro'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 8000)"
             class="px-4 py-3 rounded bg-red-100 border border-red-400 text-red-800 text-sm">
            {{ session('erro') }}
        </div>
    @endif

    {{-- Header com resumo + botão conectar --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white shadow rounded-lg p-4">
            <p class="text-xs text-gray-400 uppercase font-medium">Entradas (período)</p>
            <p class="text-2xl font-bold text-green-700 mt-1">R$ {{ number_format($totalEntradas, 2, ',', '.') }}</p>
        </div>
        <div class="bg-white shadow rounded-lg p-4">
            <p class="text-xs text-gray-400 uppercase font-medium">Saídas (período)</p>
            <p class="text-2xl font-bold text-red-600 mt-1">R$ {{ number_format($totalSaidas, 2, ',', '.') }}</p>
        </div>
        <div class="bg-white shadow rounded-lg p-4">
            <p class="text-xs text-gray-400 uppercase font-medium">Saldo Líquido</p>
            <p class="text-2xl font-bold {{ ($totalEntradas - $totalSaidas) >= 0 ? 'text-indigo-700' : 'text-red-700' }} mt-1">
                R$ {{ number_format($totalEntradas - $totalSaidas, 2, ',', '.') }}
            </p>
        </div>
        <div class="bg-white shadow rounded-lg p-4 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-400 uppercase font-medium">Não Importadas</p>
                <p class="text-2xl font-bold text-yellow-600 mt-1">{{ $naoImportadas }}</p>
            </div>
            @livewire('open-finance.conectar')
        </div>
    </div>

    {{-- Filtro de período --}}
    <div class="bg-white shadow rounded-lg p-4">
        <div class="flex flex-wrap items-center gap-3">
            <span class="text-sm text-gray-500 font-medium">Período:</span>
            <input wire:model="filtroDataInicio" type="date" class="border-gray-300 rounded-md shadow-sm text-sm">
            <span class="text-xs text-gray-400">até</span>
            <input wire:model="filtroDataFim" type="date" class="border-gray-300 rounded-md shadow-sm text-sm">
            <select wire:model="filtroTipo" class="border-gray-300 rounded-md shadow-sm text-sm">
                <option value="">Créditos e Débitos</option>
                <option value="CREDITO">Apenas Créditos</option>
                <option value="DEBITO">Apenas Débitos</option>
            </select>
        </div>
    </div>

    {{-- Lista de conexões --}}
    @forelse ($conexoes as $conexao)
        <div class="bg-white shadow rounded-lg overflow-hidden">
            {{-- Cabeçalho da conexão --}}
            <div class="flex items-center justify-between px-5 py-4 cursor-pointer hover:bg-gray-50"
                 wire:click="abrirConexao({{ $conexao->id }})">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-{{ \App\Models\OpenFinanceConexao::$bancos[$conexao->codigo_banco]['cor'] ?? 'gray' }}-100
                                flex items-center justify-center font-bold text-sm text-gray-700">
                        {{ $conexao->codigo_banco }}
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">{{ $conexao->nome_banco }}</p>
                        <p class="text-xs text-gray-400">
                            {{ $conexao->ambiente }}
                            @if ($conexao->ultima_sincronizacao)
                                · Sync: {{ $conexao->ultima_sincronizacao->format('d/m/Y H:i') }}
                            @else
                                · Nunca sincronizado
                            @endif
                        </p>
                    </div>
                    {{-- Contas e saldo total --}}
                    @if ($conexao->contas->count() > 0)
                        <div class="hidden md:flex items-center gap-3 ml-4">
                            @foreach ($conexao->contas as $c)
                                <div class="text-xs bg-gray-50 rounded px-2 py-1 border border-gray-100">
                                    <span class="text-gray-500">{{ $c->label_tipo }}</span>
                                    <span class="font-mono font-semibold ml-1">R$ {{ number_format($c->saldo_disponivel, 2, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
                <div class="flex items-center gap-3">
                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium
                                 bg-{{ $conexao->cor_status }}-100 text-{{ $conexao->cor_status }}-700">
                        {{ $conexao->label_status }}
                    </span>
                    <svg class="w-4 h-4 text-gray-400 transition-transform {{ $conexaoAberta === $conexao->id ? 'rotate-180' : '' }}"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>
            </div>

            {{-- Painel expandido --}}
            @if ($conexaoAberta === $conexao->id)
                <div class="border-t border-gray-100">
                    {{-- Ações --}}
                    <div class="flex items-center gap-3 px-5 py-3 bg-gray-50 border-b border-gray-100">
                        @if ($conexao->status === 'AUTORIZADA')
                            <button wire:click="sincronizar({{ $conexao->id }})"
                                    class="px-3 py-1.5 text-xs font-medium bg-indigo-600 text-white rounded hover:bg-indigo-700"
                                    wire:loading.attr="disabled" wire:target="sincronizar({{ $conexao->id }})">
                                <span wire:loading.remove wire:target="sincronizar({{ $conexao->id }})">↺ Sincronizar</span>
                                <span wire:loading wire:target="sincronizar({{ $conexao->id }})">Sincronizando...</span>
                            </button>
                        @endif

                        @if ($confirmandoRevogacao === $conexao->id)
                            <span class="text-sm text-red-600">
                                Revogar acesso?
                                <button wire:click="revogar" class="font-bold hover:underline ml-1">Sim</button> /
                                <button wire:click="cancelarRevogacao" class="hover:underline">Não</button>
                            </span>
                        @else
                            <button wire:click="confirmarRevogacao({{ $conexao->id }})"
                                    class="px-3 py-1.5 text-xs font-medium border border-red-300 text-red-600 rounded hover:bg-red-50">
                                Revogar Conexão
                            </button>
                        @endif

                        @if ($conexao->error_message)
                            <p class="text-xs text-red-500 flex-1">Erro: {{ $conexao->error_message }}</p>
                        @endif
                    </div>

                    {{-- Contas (mobile) --}}
                    @if ($conexao->contas->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 p-4 border-b border-gray-100">
                            @foreach ($conexao->contas as $conta)
                                <div class="bg-gradient-to-r from-indigo-50 to-blue-50 rounded-lg p-3 flex items-start justify-between">
                                    <div>
                                        <p class="text-xs font-semibold text-indigo-800">{{ $conta->label_tipo }}</p>
                                        <p class="text-xs text-gray-500 font-mono">{{ $conta->agencia_conta }}</p>
                                        @if ($conta->nome_titular)
                                            <p class="text-xs text-gray-400 mt-0.5">{{ $conta->nome_titular }}</p>
                                        @endif
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xs text-gray-400">Disponível</p>
                                        <p class="font-bold font-mono text-green-700">R$ {{ number_format($conta->saldo_disponivel, 2, ',', '.') }}</p>
                                        @if ((float)$conta->saldo_bloqueado > 0)
                                            <p class="text-xs text-orange-500 font-mono">Bloq: R$ {{ number_format($conta->saldo_bloqueado, 2, ',', '.') }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Transações --}}
                    @if ($transacoes->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm divide-y divide-gray-100">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs text-gray-400 font-medium uppercase">Data</th>
                                        <th class="px-4 py-2 text-left text-xs text-gray-400 font-medium uppercase">Descrição</th>
                                        <th class="px-4 py-2 text-left text-xs text-gray-400 font-medium uppercase hidden md:table-cell">Contraparte</th>
                                        <th class="px-4 py-2 text-left text-xs text-gray-400 font-medium uppercase hidden md:table-cell">Tipo Op.</th>
                                        <th class="px-4 py-2 text-right text-xs text-gray-400 font-medium uppercase">Valor</th>
                                        <th class="px-4 py-2 text-center text-xs text-gray-400 font-medium uppercase">Importar</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach ($transacoes as $tx)
                                        <tr class="{{ $tx->importada ? 'bg-green-50' : 'hover:bg-gray-50' }}">
                                            <td class="px-4 py-2 text-xs text-gray-500 whitespace-nowrap">
                                                {{ $tx->data_transacao->format('d/m/Y') }}
                                            </td>
                                            <td class="px-4 py-2 text-xs text-gray-700">
                                                {{ $tx->descricao ?: '—' }}
                                            </td>
                                            <td class="px-4 py-2 text-xs text-gray-500 hidden md:table-cell">
                                                {{ $tx->nome_contraparte ?: '—' }}
                                            </td>
                                            <td class="px-4 py-2 text-xs hidden md:table-cell">
                                                <span class="px-1.5 py-0.5 rounded text-xs font-mono bg-gray-100 text-gray-600">
                                                    {{ $tx->tipo_operacao ?: '—' }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-2 text-right font-mono text-xs font-semibold text-{{ $tx->cor_tipo }}-700 whitespace-nowrap">
                                                {{ $tx->signal_valor }}
                                            </td>
                                            <td class="px-4 py-2 text-center">
                                                @if ($tx->importada)
                                                    <span class="text-xs text-green-600 font-medium">✓ Importada</span>
                                                @else
                                                    <button wire:click="importarTransacao({{ $tx->id }})"
                                                            class="text-xs text-indigo-600 hover:text-indigo-900 font-medium hover:underline">
                                                        → Título
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @elseif ($conexaoAberta === $conexao->id && $conexao->status === 'AUTORIZADA')
                        <p class="text-center text-gray-400 text-sm py-6">
                            Nenhuma transação encontrada. Clique em "Sincronizar" para importar do banco.
                        </p>
                    @elseif ($conexaoAberta === $conexao->id)
                        <p class="text-center text-gray-400 text-sm py-6">
                            Conexão não autorizada. Revogue e conecte novamente.
                        </p>
                    @endif
                </div>
            @endif
        </div>
    @empty
        <div class="bg-white shadow rounded-lg p-12 text-center">
            <div class="text-5xl mb-4">🏦</div>
            <h3 class="text-lg font-semibold text-gray-700 mb-2">Nenhum banco conectado</h3>
            <p class="text-sm text-gray-500 mb-5">
                Conecte sua conta bancária via Open Finance Brasil para importar extratos e transações automaticamente.
            </p>
            @livewire('open-finance.conectar')
        </div>
    @endforelse
</div>
