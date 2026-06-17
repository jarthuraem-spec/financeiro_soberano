<div>
    <form wire:submit.prevent="salvar" class="space-y-5">

        {{-- Estabelecimento e Pessoa --}}
        <div class="bg-white shadow rounded-lg p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-3">Prestador / Tomador</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Estabelecimento Prestador *</label>
                    <select wire:model="estabelecimento_id"
                            class="w-full border-gray-300 rounded-md shadow-sm text-sm @error('estabelecimento_id') border-red-500 @enderror">
                        <option value="">— Selecione —</option>
                        @foreach ($estabelecimentos as $est)
                            <option value="{{ $est->id }}">{{ $est->nome_fantasia ?: $est->razao_social }} ({{ $est->prefeitura }})</option>
                        @endforeach
                    </select>
                    @error('estabelecimento_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tomador (Pessoa Cadastrada)</label>
                    <select wire:model="pessoa_id" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="">— Preencher manualmente abaixo —</option>
                        @foreach ($pessoas as $p)
                            <option value="{{ $p->id }}">{{ $p->nome }}</option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-400 mt-0.5">Ao selecionar, preenche os campos do tomador automaticamente.</p>
                </div>
            </div>
        </div>

        {{-- RPS e Datas --}}
        <div class="bg-white shadow rounded-lg p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-3">Identificação do RPS</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Número RPS *</label>
                    <input wire:model.defer="numero_rps" type="number" min="1"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm font-mono @error('numero_rps') border-red-500 @enderror">
                    @error('numero_rps') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Série</label>
                    <input wire:model.defer="serie_rps" type="text" maxlength="5"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm font-mono">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Data de Emissão *</label>
                    <input wire:model.defer="data_emissao" type="date"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm @error('data_emissao') border-red-500 @enderror">
                    @error('data_emissao') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Competência *</label>
                    <input wire:model.defer="data_competencia" type="date"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm @error('data_competencia') border-red-500 @enderror">
                    @error('data_competencia') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- Serviço --}}
        <div class="bg-white shadow rounded-lg p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-3">Dados do Serviço</h3>
            <div class="space-y-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Discriminação do Serviço * <span class="text-xs text-gray-400">(max 2000 chars)</span></label>
                    <textarea wire:model.defer="discriminacao" rows="3" maxlength="2000"
                              class="w-full border-gray-300 rounded-md shadow-sm text-sm @error('discriminacao') border-red-500 @enderror"
                              placeholder="Descreva os serviços prestados..."></textarea>
                    @error('discriminacao') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Código LC 116 *</label>
                        <input wire:model.defer="item_lista_servico" type="text" placeholder="Ex: 01.07, 14.01"
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm font-mono @error('item_lista_servico') border-red-500 @enderror">
                        @error('item_lista_servico') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Código CNAE</label>
                        <input wire:model.defer="codigo_cnae" type="text" placeholder="Ex: 6201500"
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm font-mono">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Cód. Tributação Municipal</label>
                        <input wire:model.defer="codigo_tributacao_municipio" type="text"
                               class="w-full border-gray-300 rounded-md shadow-sm text-sm font-mono">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Natureza da Operação *</label>
                        <select wire:model.defer="natureza_operacao" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                            @foreach (\App\Models\NfSe::$naturezaOperacao as $k => $v)
                                <option value="{{ $k }}">{{ $k }} — {{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Exigibilidade ISS</label>
                        <select wire:model.defer="exigibilidade_iss" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                            @foreach (\App\Models\NfSe::$exigibilidadeIss as $k => $v)
                                <option value="{{ $k }}">{{ $k }} — {{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-col justify-end gap-2 pb-1">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" wire:model="optante_simples_nacional" class="rounded text-indigo-600">
                            <span class="text-sm text-gray-700">Optante do Simples</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" wire:model="incentivador_cultural" class="rounded text-indigo-600">
                            <span class="text-sm text-gray-700">Incentivador Cultural</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        {{-- Valores --}}
        <div class="bg-white shadow rounded-lg p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-3">Valores</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Valor dos Serviços *</label>
                    <input wire:model="valor_servico" wire:change="calcular" type="number" step="0.01" min="0.01"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm @error('valor_servico') border-red-500 @enderror">
                    @error('valor_servico') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deduções</label>
                    <input wire:model="valor_deducoes" wire:change="calcular" type="number" step="0.01" min="0"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alíquota ISS (%) *</label>
                    <input wire:model="aliquota_iss_pct" wire:change="calcular" type="number" step="0.01" min="0" max="100"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm @error('aliquota_iss_pct') border-red-500 @enderror">
                    @error('aliquota_iss_pct') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div class="flex items-end pb-2">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" wire:model="iss_retido" wire:change="calcular" class="rounded text-indigo-600">
                        <span class="text-sm text-gray-700">ISS Retido</span>
                    </label>
                </div>
                {{-- Retenções --}}
                <div><label class="block text-xs text-gray-500 mb-1">PIS</label>
                    <input wire:model="valor_pis" wire:change="calcular" type="number" step="0.01" min="0" class="w-full border-gray-300 rounded-md shadow-sm text-sm"></div>
                <div><label class="block text-xs text-gray-500 mb-1">COFINS</label>
                    <input wire:model="valor_cofins" wire:change="calcular" type="number" step="0.01" min="0" class="w-full border-gray-300 rounded-md shadow-sm text-sm"></div>
                <div><label class="block text-xs text-gray-500 mb-1">INSS</label>
                    <input wire:model="valor_inss" wire:change="calcular" type="number" step="0.01" min="0" class="w-full border-gray-300 rounded-md shadow-sm text-sm"></div>
                <div><label class="block text-xs text-gray-500 mb-1">IR</label>
                    <input wire:model="valor_ir" wire:change="calcular" type="number" step="0.01" min="0" class="w-full border-gray-300 rounded-md shadow-sm text-sm"></div>
                <div><label class="block text-xs text-gray-500 mb-1">CSLL</label>
                    <input wire:model="valor_csll" wire:change="calcular" type="number" step="0.01" min="0" class="w-full border-gray-300 rounded-md shadow-sm text-sm"></div>
                <div><label class="block text-xs text-gray-500 mb-1">Outras Retenções</label>
                    <input wire:model="outras_retencoes" wire:change="calcular" type="number" step="0.01" min="0" class="w-full border-gray-300 rounded-md shadow-sm text-sm"></div>
                <div><label class="block text-xs text-gray-500 mb-1">Desc. Incondicionado</label>
                    <input wire:model="desconto_incondicionado" wire:change="calcular" type="number" step="0.01" min="0" class="w-full border-gray-300 rounded-md shadow-sm text-sm"></div>
                <div><label class="block text-xs text-gray-500 mb-1">Desc. Condicionado</label>
                    <input wire:model="desconto_condicionado" wire:change="calcular" type="number" step="0.01" min="0" class="w-full border-gray-300 rounded-md shadow-sm text-sm"></div>
            </div>

            {{-- Resultado calculado --}}
            <div class="mt-4 bg-indigo-50 rounded-lg p-3 grid grid-cols-2 gap-3 text-center">
                <div>
                    <p class="text-xs text-gray-400">ISS Calculado</p>
                    <p class="text-lg font-bold text-indigo-700 font-mono">R$ {{ $valor_iss_calc }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Valor Líquido da NFS-e</p>
                    <p class="text-lg font-bold text-green-700 font-mono">R$ {{ $valor_liquido_calc }}</p>
                </div>
            </div>
        </div>

        {{-- Tomador --}}
        <div class="bg-white shadow rounded-lg p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-3">Dados do Tomador</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipo</label>
                    <select wire:model.defer="tomador_tipo" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="PF">Pessoa Física</option>
                        <option value="PJ">Pessoa Jurídica</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">CPF / CNPJ</label>
                    <input wire:model.defer="tomador_cpf_cnpj" type="text"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm font-mono">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Razão Social / Nome</label>
                    <input wire:model.defer="tomador_razao_social" type="text"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Inscrição Municipal</label>
                    <input wire:model.defer="tomador_im" type="text"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm font-mono">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">E-mail</label>
                    <input wire:model.defer="tomador_email" type="email"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm @error('tomador_email') border-red-500 @enderror">
                    @error('tomador_email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Telefone</label>
                    <input wire:model.defer="tomador_telefone" type="text"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>

                {{-- Endereço do tomador --}}
                <div class="md:col-span-2 border-t border-gray-100 pt-3 mt-1">
                    <p class="text-xs text-gray-500 mb-2 font-medium">Endereço do Tomador</p>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">CEP</label>
                            <div class="flex gap-1">
                                <input wire:model.defer="tomador_cep" type="text"
                                       class="flex-1 border-gray-300 rounded-md shadow-sm text-sm font-mono">
                                <button type="button" wire:click="buscarTomadorCep"
                                        class="px-2 py-1 bg-gray-100 hover:bg-gray-200 rounded text-xs border border-gray-300">
                                    Buscar
                                </button>
                            </div>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs text-gray-500 mb-1">Logradouro</label>
                            <input wire:model.defer="tomador_logradouro" type="text"
                                   class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Número</label>
                            <input wire:model.defer="tomador_numero" type="text"
                                   class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Complemento</label>
                            <input wire:model.defer="tomador_complemento" type="text"
                                   class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Bairro</label>
                            <input wire:model.defer="tomador_bairro" type="text"
                                   class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Cidade</label>
                            <input wire:model.defer="tomador_cidade" type="text"
                                   class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">UF</label>
                            <input wire:model.defer="tomador_uf" type="text" maxlength="2"
                                   class="w-full border-gray-300 rounded-md shadow-sm text-sm text-center uppercase">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Cód. IBGE</label>
                            <input wire:model.defer="tomador_codigo_municipio" type="text"
                                   class="w-full border-gray-300 rounded-md shadow-sm text-sm font-mono">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Botões --}}
        <div class="flex items-center justify-between">
            <a href="{{ route('nfse.index') }}"
               class="px-4 py-2 border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-50">
                Cancelar
            </a>
            <button type="submit"
                    class="px-6 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700"
                    wire:loading.attr="disabled">
                <span wire:loading.remove>Salvar Rascunho</span>
                <span wire:loading>Salvando...</span>
            </button>
        </div>
    </form>
</div>
