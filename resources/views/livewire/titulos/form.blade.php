<div>
    <form wire:submit.prevent="salvar" class="space-y-6">

        {{-- Tipo de título --}}
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-base font-semibold text-gray-700 mb-4">Tipo de Título</h3>
            <div class="flex gap-4">
                <label class="flex items-center gap-2 cursor-pointer px-4 py-3 rounded-lg border-2
                    {{ $tipo === 'PAGAR' ? 'border-red-400 bg-red-50' : 'border-gray-200' }}">
                    <input wire:model="tipo" type="radio" value="PAGAR" class="text-red-600">
                    <div>
                        <p class="font-semibold text-sm text-red-700">Conta a Pagar</p>
                        <p class="text-xs text-gray-400">Despesas, fornecedores, obrigações</p>
                    </div>
                </label>
                <label class="flex items-center gap-2 cursor-pointer px-4 py-3 rounded-lg border-2
                    {{ $tipo === 'RECEBER' ? 'border-green-400 bg-green-50' : 'border-gray-200' }}">
                    <input wire:model="tipo" type="radio" value="RECEBER" class="text-green-600">
                    <div>
                        <p class="font-semibold text-sm text-green-700">Conta a Receber</p>
                        <p class="text-xs text-gray-400">Receitas, clientes, cobranças</p>
                    </div>
                </label>
            </div>
        </div>

        {{-- Dados principais --}}
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-base font-semibold text-gray-700 mb-4">Dados do Título</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Descrição *</label>
                    <input wire:model.defer="descricao" type="text"
                           placeholder="Ex: Aluguel julho/2026, NF 1234, Mensalidade..."
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm @error('descricao') border-red-500 @enderror">
                    @error('descricao') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Número do Documento</label>
                    <input wire:model.defer="numero_documento" type="text"
                           placeholder="NF, boleto, contrato..."
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Categoria</label>
                    <input wire:model.defer="categoria" type="text"
                           placeholder="Ex: Aluguel, Salário, Venda..."
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm" list="categorias-list">
                    <datalist id="categorias-list">
                        <option value="Aluguel"><option value="Salário"><option value="Fornecedor">
                        <option value="Cliente"><option value="Imposto"><option value="Serviço">
                        <option value="Produto"><option value="Energia"><option value="Água">
                        <option value="Internet"><option value="Telefone">
                    </datalist>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ $tipo === 'PAGAR' ? 'Fornecedor / Credor' : 'Cliente / Devedor' }}
                    </label>
                    <select wire:model.defer="pessoa_id" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="">— Sem vínculo —</option>
                        @foreach ($pessoas as $p)
                            <option value="{{ $p->id }}">{{ $p->nome }}</option>
                        @endforeach
                    </select>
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

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Conta Bancária</label>
                    <select wire:model.defer="conta_bancaria_id" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="">— Sem vínculo —</option>
                        @foreach ($contas as $c)
                            <option value="{{ $c->id }}">{{ $c->nome_conta }} ({{ $c->nome_banco }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Plano de Contas</label>
                    <select wire:model.defer="plano_conta_id" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="">— Sem vínculo —</option>
                        @foreach ($planoContas as $pc)
                            <option value="{{ $pc->id }}">{{ $pc->codigo }} — {{ $pc->nome }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- Valor e datas --}}
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-base font-semibold text-gray-700 mb-4">Valor e Datas</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Valor (R$) *</label>
                    <input wire:model.defer="valor_original" type="number" step="0.01" min="0.01"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm @error('valor_original') border-red-500 @enderror">
                    @error('valor_original') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Data de Emissão *</label>
                    <input wire:model.defer="data_emissao" type="date"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm @error('data_emissao') border-red-500 @enderror">
                    @error('data_emissao') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Data de Vencimento *</label>
                    <input wire:model.defer="data_vencimento" type="date"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm @error('data_vencimento') border-red-500 @enderror">
                    @error('data_vencimento') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Competência</label>
                    <input wire:model.defer="data_competencia" type="date"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                    <p class="mt-0.5 text-xs text-gray-400">Mês/ano de referência do lançamento</p>
                </div>
            </div>
        </div>

        {{-- Parcelamento (só na criação) --}}
        @if (!$titulo || !$titulo->exists)
        <div class="bg-white shadow rounded-lg p-6">
            <div class="flex items-center gap-2 mb-3">
                <input wire:model="parcelar" type="checkbox" id="parcelar" class="rounded text-indigo-600">
                <label for="parcelar" class="text-sm font-semibold text-gray-700 cursor-pointer">Parcelar</label>
            </div>
            @if ($parcelar)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-2">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Número de Parcelas *</label>
                    <input wire:model.defer="total_parcelas" type="number" min="2" max="360"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm @error('total_parcelas') border-red-500 @enderror">
                    @error('total_parcelas') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Intervalo (dias) *</label>
                    <input wire:model.defer="intervalo_dias" type="number" min="1" max="365"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm @error('intervalo_dias') border-red-500 @enderror">
                    <p class="mt-0.5 text-xs text-gray-400">30 = mensal · 15 = quinzenal</p>
                    @error('intervalo_dias') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div class="flex items-end pb-1">
                    <p class="text-xs text-indigo-700 bg-indigo-50 rounded p-2 leading-relaxed">
                        Serão criados <strong>{{ $total_parcelas }}</strong> títulos com vencimento
                        a cada <strong>{{ $intervalo_dias }}</strong> dias a partir
                        de <strong>{{ $data_vencimento }}</strong>.
                    </p>
                </div>
            </div>
            @endif
        </div>
        @endif

        {{-- Observações --}}
        <div class="bg-white shadow rounded-lg p-6">
            <label class="block text-sm font-medium text-gray-700 mb-1">Observações</label>
            <textarea wire:model.defer="observacoes" rows="2"
                      class="w-full border-gray-300 rounded-md shadow-sm text-sm"></textarea>
        </div>

        {{-- Botões --}}
        <div class="flex items-center justify-between">
            <a href="{{ route('titulos.index') }}"
               class="px-4 py-2 border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-50">
                Cancelar
            </a>
            <button type="submit"
                    class="px-6 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700"
                    wire:loading.attr="disabled">
                <span wire:loading.remove>
                    {{ ($parcelar && (!$titulo || !$titulo->exists)) ? 'Criar Parcelas' : 'Salvar' }}
                </span>
                <span wire:loading>Salvando...</span>
            </button>
        </div>

    </form>
</div>
