<div>
    <form wire:submit.prevent="salvar" class="space-y-6">

        {{-- Identificação --}}
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-base font-semibold text-gray-700 mb-4">Identificação</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Razão Social *</label>
                    <input wire:model.defer="razao_social" type="text"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm @error('razao_social') border-red-500 @enderror">
                    @error('razao_social') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nome Fantasia</label>
                    <input wire:model.defer="nome_fantasia" type="text"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">CNPJ *</label>
                    <input wire:model.defer="cnpj" type="text" placeholder="00.000.000/0000-00"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm font-mono @error('cnpj') border-red-500 @enderror">
                    @error('cnpj') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Inscrição Municipal (I.M.)</label>
                    <input wire:model.defer="im" type="text"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Inscrição Estadual (I.E.)</label>
                    <input wire:model.defer="ie" type="text"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pessoa Jurídica (Cadastro de Pessoas)</label>
                    <select wire:model.defer="pessoa_id" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="">— Não vinculada —</option>
                        @foreach ($pessoas as $p)
                            <option value="{{ $p->id }}">{{ $p->nome }} {{ $p->cnpj ? '(' . $p->cnpj . ')' : '' }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Regime Tributário *</label>
                    <select wire:model.defer="regime_tributario" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="SIMPLES_NACIONAL">Simples Nacional</option>
                        <option value="MEI">MEI</option>
                        <option value="LUCRO_PRESUMIDO">Lucro Presumido</option>
                        <option value="LUCRO_REAL">Lucro Real</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- NFS-e / Prefeitura --}}
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-base font-semibold text-gray-700 mb-4">Emissão de NFS-e</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Prefeitura *</label>
                    <select wire:model="prefeitura" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="SAO_PAULO">São Paulo</option>
                        <option value="GUARULHOS">Guarulhos</option>
                        <option value="OUTRA">Outra</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Código IBGE do Município</label>
                    <input wire:model.defer="municipio_ibge" type="text" placeholder="Ex: 3550308"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm font-mono">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Código do Serviço (LC 116/03)</label>
                    <input wire:model.defer="codigo_servico" type="text" placeholder="Ex: 17.01"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm font-mono">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alíquota ISS (%)</label>
                    <input wire:model.defer="aliquota_iss" type="number" step="0.01" min="0" max="100"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm @error('aliquota_iss') border-red-500 @enderror">
                    @error('aliquota_iss') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Descrição do Serviço</label>
                    <textarea wire:model.defer="descricao_servico" rows="2"
                              placeholder="Descrição que aparecerá nas notas fiscais..."
                              class="w-full border-gray-300 rounded-md shadow-sm text-sm"></textarea>
                </div>

                <div class="md:col-span-2 flex flex-wrap gap-4 pt-1">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" wire:model.defer="optante_simples" class="rounded text-indigo-600">
                        <span class="text-sm text-gray-700">Optante pelo Simples Nacional</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" wire:model.defer="incentivador_cultural" class="rounded text-indigo-600">
                        <span class="text-sm text-gray-700">Incentivador Cultural</span>
                    </label>
                </div>
            </div>
        </div>

        {{-- Credenciais da Prefeitura --}}
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-base font-semibold text-gray-700 mb-1">Credenciais de Acesso à Prefeitura</h3>
            <p class="text-xs text-gray-400 mb-4">Usadas para emissão automática de NFS-e. A senha é armazenada criptografada.</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Login / Usuário</label>
                    <input wire:model.defer="login_prefeitura" type="text" autocomplete="off"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Senha
                        @if ($estabelecimento && $estabelecimento->exists)
                            <label class="ml-2 font-normal text-xs text-gray-400 cursor-pointer">
                                <input type="checkbox" wire:model="alterarSenha" class="rounded"> alterar
                            </label>
                        @endif
                    </label>
                    <input wire:model.defer="senha_prefeitura" type="password" autocomplete="new-password"
                           @if ($estabelecimento && $estabelecimento->exists && !$alterarSenha) disabled placeholder="••••••••" @endif
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm disabled:bg-gray-50 @error('senha_prefeitura') border-red-500 @enderror">
                    @error('senha_prefeitura') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- Certificado Digital NFS-e --}}
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-base font-semibold text-gray-700 mb-1">Certificado Digital (NFS-e)</h3>
            <p class="text-xs text-gray-400 mb-4">Arquivo .pfx / .p12 para assinatura digital dos XMLs. A senha é armazenada criptografada.</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ambiente NFS-e *</label>
                    <select wire:model.defer="ambiente_nfse" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="HOMOLOGACAO">Homologação (testes)</option>
                        <option value="PRODUCAO">Produção</option>
                    </select>
                    @if ($ambiente_nfse === 'PRODUCAO')
                        <p class="mt-1 text-xs text-orange-600 font-medium">⚠ Produção — as NFS-e emitidas terão validade fiscal.</p>
                    @endif
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Certificado .pfx / .p12 (máx 2MB)</label>
                    <input wire:model="certificado_digital" type="file" accept=".pfx,.p12"
                           class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded file:border file:border-gray-300 file:text-sm file:bg-gray-50 hover:file:bg-gray-100">
                    @error('certificado_digital') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    @if ($estabelecimento && $estabelecimento->certificado_digital_path)
                        <p class="mt-1 text-xs text-green-600">
                            ✓ Certificado já cadastrado.
                            @if ($certificado_digital) Novo arquivo irá substituí-lo. @endif
                        </p>
                    @endif
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Senha do Certificado
                        @if ($estabelecimento && $estabelecimento->exists && $estabelecimento->senha_certificado)
                            <label class="ml-2 font-normal text-xs text-gray-400 cursor-pointer">
                                <input type="checkbox" wire:model="alterarSenhaCertificado" class="rounded"> alterar
                            </label>
                        @endif
                    </label>
                    <input wire:model.defer="senha_certificado" type="password" autocomplete="new-password"
                           @if ($estabelecimento && $estabelecimento->exists && $estabelecimento->senha_certificado && !$alterarSenhaCertificado)
                               disabled placeholder="••••••••"
                           @endif
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm disabled:bg-gray-50 @error('senha_certificado') border-red-500 @enderror">
                    @error('senha_certificado') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

            </div>
        </div>

        {{-- Contato --}}
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-base font-semibold text-gray-700 mb-4">Contato</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">E-mail</label>
                    <input wire:model.defer="email" type="email"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm @error('email') border-red-500 @enderror">
                    @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Telefone</label>
                    <input wire:model.defer="telefone" type="text"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Site</label>
                    <input wire:model.defer="site" type="text"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>
            </div>
        </div>

        {{-- Endereço --}}
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-base font-semibold text-gray-700 mb-4">Endereço</h3>
            <div class="grid grid-cols-1 md:grid-cols-6 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">CEP</label>
                    <div class="flex gap-2">
                        <input wire:model.defer="cep" wire:keydown.enter.prevent="buscarCep"
                               type="text" placeholder="00000-000"
                               class="flex-1 border-gray-300 rounded-md shadow-sm text-sm">
                        <button type="button" wire:click="buscarCep"
                                class="px-3 py-2 bg-gray-100 border border-gray-300 rounded-md text-sm hover:bg-gray-200">
                            <span wire:loading.remove wire:target="buscarCep">Buscar</span>
                            <span wire:loading wire:target="buscarCep">...</span>
                        </button>
                    </div>
                </div>
                <div class="md:col-span-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Logradouro</label>
                    <input wire:model.defer="logradouro" type="text" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>
                <div class="md:col-span-1">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Número</label>
                    <input wire:model.defer="numero" type="text" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Complemento</label>
                    <input wire:model.defer="complemento" type="text" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>
                <div class="md:col-span-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bairro</label>
                    <input wire:model.defer="bairro" type="text" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>
                <div class="md:col-span-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Cidade</label>
                    <input wire:model.defer="cidade" type="text" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">UF</label>
                    <select wire:model.defer="uf" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        <option value=""></option>
                        @foreach (['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'] as $estado)
                            <option value="{{ $estado }}">{{ $estado }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- Logo e controle --}}
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-base font-semibold text-gray-700 mb-4">Logo e Configurações</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Logo (PNG/JPG até 1MB)</label>
                    <input wire:model="logo" type="file" accept="image/*"
                           class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded file:border file:border-gray-300 file:text-sm file:bg-gray-50 hover:file:bg-gray-100">
                    @error('logo') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    @if ($logo)
                        <img src="{{ $logo->temporaryUrl() }}" class="mt-2 h-16 rounded border border-gray-200">
                    @elseif ($estabelecimento && $estabelecimento->logo)
                        <img src="{{ asset('storage/' . $estabelecimento->logo) }}" class="mt-2 h-16 rounded border border-gray-200">
                    @endif
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Observações</label>
                    <textarea wire:model.defer="observacoes" rows="3"
                              class="w-full border-gray-300 rounded-md shadow-sm text-sm"></textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" wire:model.defer="ativo" class="rounded text-indigo-600">
                        <span class="text-sm font-medium text-gray-700">Estabelecimento ativo</span>
                    </label>
                </div>
            </div>
        </div>

        {{-- Botões --}}
        <div class="flex items-center justify-between">
            <a href="{{ route('estabelecimentos.index') }}"
               class="px-4 py-2 border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-50">
                Cancelar
            </a>
            <button type="submit"
                    class="px-6 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 disabled:opacity-50"
                    wire:loading.attr="disabled">
                <span wire:loading.remove>Salvar</span>
                <span wire:loading>Salvando...</span>
            </button>
        </div>

    </form>
</div>
