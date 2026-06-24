<x-guest-layout>
    <div class="min-h-screen flex">

        {{-- ── PAINEL ESQUERDO (branding) ──────────────────────────────── --}}
        <div class="hidden lg:flex lg:w-1/2 flex-col justify-between p-12"
             style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4338ca 100%);">

            {{-- Logo --}}
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white bg-opacity-20 flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <span class="text-xl font-bold text-white">Financeiro <span class="text-indigo-300">{{ config('app.empresa') }}</span></span>
            </div>

            {{-- Tagline --}}
            <div>
                <h2 class="text-4xl font-extrabold text-white leading-tight mb-4">
                    Controle total das<br>finanças da sua empresa
                </h2>
                <p class="text-indigo-200 text-base mb-10">
                    Sistema integrado para gestão financeira, emissão de NFS-e e conexão com Open Finance Brasil.
                </p>

                {{-- Feature list --}}
                <ul class="space-y-4">
                    @foreach ([
                        ['🏷️', 'Contas a Pagar e Receber com parcelamento'],
                        ['🏦', 'Open Finance — 12 bancos conectados'],
                        ['📄', 'NFS-e para São Paulo e Guarulhos'],
                        ['📁', 'Upload de SPED, ECD, ECF e MANAD'],
                        ['🏢', 'Multi-empresa com dados isolados'],
                    ] as [$icon, $text])
                        <li class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-white bg-opacity-10 flex items-center justify-center text-base shrink-0">{{ $icon }}</span>
                            <span class="text-sm text-indigo-100">{{ $text }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Footer do painel --}}
            <p class="text-xs text-indigo-400">© {{ date('Y') }} Financeiro {{ config('app.empresa') }}</p>
        </div>

        {{-- ── PAINEL DIREITO (formulário) ──────────────────────────────── --}}
        <div class="w-full lg:w-1/2 flex items-center justify-center bg-gray-50 px-6 py-12">
            <div class="w-full max-w-sm">

                {{-- Logo mobile --}}
                <div class="flex items-center gap-2 mb-8 lg:hidden">
                    <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <span class="text-lg font-bold text-gray-900">Financeiro <span class="text-indigo-600">{{ config('app.empresa') }}</span></span>
                </div>

                <h1 class="text-2xl font-extrabold text-gray-900 mb-1">Bem-vindo de volta</h1>
                <p class="text-sm text-gray-500 mb-8">Informe suas credenciais para acessar o sistema.</p>

                {{-- Erros de validação --}}
                <x-jet-validation-errors class="mb-4" />

                @if (session('status'))
                    <div class="mb-4 px-4 py-3 rounded-lg bg-green-50 border border-green-200 text-sm text-green-700">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- Formulário --}}
                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    {{-- E-mail --}}
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">E-mail</label>
                        <input id="email" name="email" type="email"
                               value="{{ old('email') }}" required autofocus autocomplete="email"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm text-gray-900
                                      placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500
                                      focus:border-indigo-500 transition-colors"
                               placeholder="seu@email.com.br">
                    </div>

                    {{-- Senha --}}
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="password" class="block text-sm font-medium text-gray-700">Senha</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                   class="text-xs text-indigo-600 hover:text-indigo-800 hover:underline">
                                    Esqueci a senha
                                </a>
                            @endif
                        </div>
                        <input id="password" name="password" type="password"
                               required autocomplete="current-password"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm text-gray-900
                                      placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500
                                      focus:border-indigo-500 transition-colors"
                               placeholder="••••••••">
                    </div>

                    {{-- Lembrar --}}
                    <div class="flex items-center gap-2">
                        <input id="remember_me" name="remember" type="checkbox"
                               class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                        <label for="remember_me" class="text-sm text-gray-600 cursor-pointer">
                            Manter conectado
                        </label>
                    </div>

                    {{-- Submit --}}
                    <button type="submit"
                            class="w-full py-3 px-4 bg-indigo-600 text-white font-semibold rounded-xl
                                   hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2
                                   focus:ring-indigo-500 transition-colors text-sm">
                        Entrar no Sistema
                    </button>
                </form>

                {{-- Registrar --}}
                @if (Route::has('register'))
                    <p class="mt-6 text-center text-sm text-gray-500">
                        Não tem uma conta?
                        <a href="{{ route('register') }}" class="text-indigo-600 font-medium hover:underline">
                            Criar conta grátis
                        </a>
                    </p>
                @endif

                {{-- Voltar para o site --}}
                <div class="mt-8 text-center">
                    <a href="{{ route('welcome') }}" class="text-xs text-gray-400 hover:text-gray-600">
                        ← Voltar ao início
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-guest-layout>
