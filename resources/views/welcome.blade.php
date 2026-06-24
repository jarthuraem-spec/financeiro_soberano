<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Financeiro {{ config('app.empresa') }} — Gestão Financeira Empresarial</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .hero-gradient { background: linear-gradient(135deg, #1e1b4b 0%, #312e81 40%, #4338ca 100%); }
        .card-hover { transition: transform .2s, box-shadow .2s; }
        .card-hover:hover { transform: translateY(-3px); box-shadow: 0 12px 32px rgba(0,0,0,.12); }
    </style>
</head>
<body class="antialiased bg-gray-50">

    {{-- ── NAVBAR ──────────────────────────────────────────────────────────── --}}
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white border-b border-gray-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                {{-- Logo --}}
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <span class="text-lg font-bold text-gray-900">Financeiro <span class="text-indigo-600">{{ config('app.empresa') }}</span></span>
                </div>

                {{-- Links --}}
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                            Ir para o Sistema
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-indigo-600 transition-colors">
                            Entrar
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                                Criar Conta
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- ── HERO ─────────────────────────────────────────────────────────────── --}}
    <section class="hero-gradient pt-16 min-h-screen flex items-center">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 text-center">
            <span class="inline-block px-3 py-1 rounded-full bg-indigo-500 bg-opacity-30 text-indigo-200 text-xs font-semibold tracking-wider uppercase mb-6">
                Gestão Financeira Completa
            </span>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-tight mb-6">
                Controle total das<br>
                <span class="text-indigo-300">finanças da sua empresa</span>
            </h1>
            <p class="text-lg sm:text-xl text-indigo-200 max-w-2xl mx-auto mb-10">
                Da emissão de NFS-e à integração com Open Finance Brasil — tudo em um sistema
                unificado, seguro e multi-empresa.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="px-8 py-4 bg-white text-indigo-700 font-bold rounded-xl text-lg hover:bg-indigo-50 transition-colors shadow-lg">
                        Acessar o Sistema →
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-8 py-4 bg-white text-indigo-700 font-bold rounded-xl text-lg hover:bg-indigo-50 transition-colors shadow-lg">
                        Entrar no Sistema →
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="px-8 py-4 border-2 border-white text-white font-bold rounded-xl text-lg hover:bg-white hover:text-indigo-700 transition-colors">
                            Criar Conta Grátis
                        </a>
                    @endif
                @endauth
            </div>

            {{-- Indicadores --}}
            <div class="grid grid-cols-3 gap-8 max-w-lg mx-auto mt-16 text-center">
                <div>
                    <p class="text-3xl font-extrabold text-white">8</p>
                    <p class="text-xs text-indigo-300 mt-1">Módulos</p>
                </div>
                <div>
                    <p class="text-3xl font-extrabold text-white">Multi</p>
                    <p class="text-xs text-indigo-300 mt-1">Empresas</p>
                </div>
                <div>
                    <p class="text-3xl font-extrabold text-white">100%</p>
                    <p class="text-xs text-indigo-300 mt-1">Web</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ── MÓDULOS ──────────────────────────────────────────────────────────── --}}
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14">
                <h2 class="text-3xl font-extrabold text-gray-900">Tudo que sua empresa precisa</h2>
                <p class="mt-3 text-gray-500 text-lg">Módulos integrados, prontos para uso</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                {{-- Pessoas --}}
                <div class="card-hover bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-1">Pessoas</h3>
                    <p class="text-sm text-gray-500">Cadastro de clientes, fornecedores e funcionários com CPF/CNPJ e contatos.</p>
                </div>

                {{-- Plano de Contas --}}
                <div class="card-hover bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-1">Plano de Contas</h3>
                    <p class="text-sm text-gray-500">Estrutura contábil hierárquica para categorização de receitas e despesas.</p>
                </div>

                {{-- Estabelecimentos --}}
                <div class="card-hover bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <div class="w-12 h-12 rounded-xl bg-purple-100 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-1">Estabelecimentos</h3>
                    <p class="text-sm text-gray-500">Gerencie múltiplas empresas/filiais com CNPJ, IM e certificado digital próprios.</p>
                </div>

                {{-- Contas Bancárias --}}
                <div class="card-hover bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <div class="w-12 h-12 rounded-xl bg-yellow-100 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-1">Contas Bancárias</h3>
                    <p class="text-sm text-gray-500">Cadastre 57 bancos com suporte a PIX, convênio de boleto e carteiras.</p>
                </div>

                {{-- Títulos --}}
                <div class="card-hover bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <div class="w-12 h-12 rounded-xl bg-orange-100 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-1">Contas a Pagar/Receber</h3>
                    <p class="text-sm text-gray-500">Títulos com parcelamento, baixas parciais e status automático (aberto, vencido, pago).</p>
                </div>

                {{-- NFS-e --}}
                <div class="card-hover bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <div class="w-12 h-12 rounded-xl bg-indigo-100 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-1">NFS-e</h3>
                    <p class="text-sm text-gray-500">Emissão de Nota Fiscal de Serviços eletrônica para São Paulo e Guarulhos via ABRASF 2.03.</p>
                </div>

                {{-- Open Finance --}}
                <div class="card-hover bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <div class="w-12 h-12 rounded-xl bg-teal-100 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-1">Open Finance Brasil</h3>
                    <p class="text-sm text-gray-500">Importe extratos bancários de 12 instituições via Open Finance. Converta transações em títulos.</p>
                </div>

                {{-- SPED --}}
                <div class="card-hover bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <div class="w-12 h-12 rounded-xl bg-red-100 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-1">SPED / MANAD</h3>
                    <p class="text-sm text-gray-500">Upload e armazenamento de arquivos fiscais (ECD, ECF, EFD, eSocial, MANAD) com leitura do cabeçalho.</p>
                </div>

            </div>
        </div>
    </section>

    {{-- ── DIFERENCIAIS ─────────────────────────────────────────────────────── --}}
    <section class="py-20 bg-gray-50">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div class="p-6">
                    <div class="text-4xl mb-3">🔐</div>
                    <h3 class="font-bold text-gray-900 mb-2">Multi-Empresa</h3>
                    <p class="text-sm text-gray-500">Times separados com dados 100% isolados. Cada empresa com seu certificado digital e credenciais de prefeitura.</p>
                </div>
                <div class="p-6">
                    <div class="text-4xl mb-3">⚡</div>
                    <h3 class="font-bold text-gray-900 mb-2">Tempo Real</h3>
                    <p class="text-sm text-gray-500">Interface reativa com Livewire. Sem recarregar a página: filtros, modais e cálculos instantâneos.</p>
                </div>
                <div class="p-6">
                    <div class="text-4xl mb-3">🇧🇷</div>
                    <h3 class="font-bold text-gray-900 mb-2">100% Brasileiro</h3>
                    <p class="text-sm text-gray-500">PIX, CNPJ, CPF, NFS-e, SPED, Open Finance Brasil — tudo conforme as normas da Receita Federal e Banco Central.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ── CTA FINAL ────────────────────────────────────────────────────────── --}}
    <section class="hero-gradient py-20">
        <div class="max-w-3xl mx-auto px-4 text-center">
            <h2 class="text-3xl font-extrabold text-white mb-4">Pronto para começar?</h2>
            <p class="text-indigo-200 text-lg mb-8">Acesse sua conta e assuma o controle financeiro da sua empresa agora mesmo.</p>
            @auth
                <a href="{{ route('dashboard') }}"
                   class="px-10 py-4 bg-white text-indigo-700 font-bold rounded-xl text-lg hover:bg-indigo-50 transition-colors shadow-lg">
                    Ir para o Dashboard →
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="px-10 py-4 bg-white text-indigo-700 font-bold rounded-xl text-lg hover:bg-indigo-50 transition-colors shadow-lg">
                    Entrar no Sistema →
                </a>
            @endauth
        </div>
    </section>

    {{-- ── FOOTER ───────────────────────────────────────────────────────────── --}}
    <footer class="bg-gray-900 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 rounded bg-indigo-600 flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <span class="text-sm font-semibold text-white">Financeiro {{ config('app.empresa') }}</span>
            </div>
            <p class="text-xs text-gray-500">Gestão financeira empresarial — © {{ date('Y') }}</p>
            @guest
                <div class="flex gap-4">
                    <a href="{{ route('login') }}" class="text-xs text-gray-400 hover:text-white">Entrar</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="text-xs text-gray-400 hover:text-white">Registrar</a>
                    @endif
                </div>
            @endguest
        </div>
    </footer>

</body>
</html>
