<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">
        <link rel="stylesheet" href="{{ mix('css/app.css') }}">
        @livewireStyles

        <script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js" defer></script>
    </head>
    <body class="font-sans antialiased bg-gray-100">
        <x-jet-banner />

        <div class="min-h-screen flex"
             x-data="{
                 sidebarOpen: (localStorage.getItem('sidebarOpen') !== 'false'),
                 userOpen: false,
                 toggleSidebar() {
                     this.sidebarOpen = !this.sidebarOpen;
                     localStorage.setItem('sidebarOpen', this.sidebarOpen ? 'true' : 'false');
                 }
             }">

            <!-- ═══════════════════════════════════════════ SIDEBAR -->
            <aside class="fixed left-0 top-0 h-full z-30 flex flex-col shadow-2xl
                          bg-blue-900 transition-all duration-300 ease-in-out overflow-hidden"
                   :class="sidebarOpen ? 'w-56' : 'w-16'">

                <!-- Logo -->
                <div class="h-14 flex items-center gap-3 px-3 border-b border-blue-800 flex-shrink-0">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 flex-1 min-w-0">
                        <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center flex-shrink-0 shadow">
                            <span class="text-blue-900 font-extrabold text-xs leading-none">FS</span>
                        </div>
                        <span class="text-white font-bold text-sm whitespace-nowrap transition-all duration-300"
                              :class="sidebarOpen ? 'opacity-100 max-w-xs' : 'opacity-0 max-w-0'">
                            Financeiro {{ config('app.empresa') }}
                        </span>
                    </a>
                </div>

                <!-- Nav Links -->
                <nav class="flex-1 overflow-y-auto py-3 px-2 space-y-0.5">

                    @php
                        $navItems = [
                            ['route' => 'dashboard',              'match' => 'dashboard',          'label' => 'Dashboard',        'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                            ['route' => 'pessoas.index',          'match' => 'pessoas.*',          'label' => 'Pessoas',          'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                            ['route' => 'plano-contas.index',     'match' => 'plano-contas.*',     'label' => 'Plano de Contas',  'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                            ['route' => 'estabelecimentos.index', 'match' => 'estabelecimentos.*', 'label' => 'Estabelecimentos', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                            ['route' => 'contas-bancarias.index', 'match' => 'contas-bancarias.*', 'label' => 'Contas Bancárias', 'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'],
                            ['route' => 'titulos.index',          'match' => 'titulos.*',          'label' => 'Títulos',          'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                            ['route' => 'openfinance.index',      'match' => 'openfinance.*',      'label' => 'Open Finance',     'icon' => 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4'],
                            ['route' => 'nfse.index',             'match' => 'nfse.*',             'label' => 'NFS-e',            'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                            ['route' => 'upload-sped.index',      'match' => 'upload-sped.*',      'label' => 'SPED / MANAD',     'icon' => 'M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12'],
                        ];
                    @endphp

                    @foreach ($navItems as $item)
                        @php $active = request()->routeIs($item['match']); @endphp
                        <a href="{{ route($item['route']) }}"
                           :title="sidebarOpen ? '' : '{{ $item['label'] }}'"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors duration-150
                                  {{ $active
                                      ? 'bg-blue-600 text-white shadow-sm'
                                      : 'text-blue-200 hover:bg-blue-800 hover:text-white' }}">
                            <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                            </svg>
                            <span class="whitespace-nowrap transition-all duration-300"
                                  :class="sidebarOpen ? 'opacity-100 max-w-xs' : 'opacity-0 max-w-0 overflow-hidden'">
                                {{ $item['label'] }}
                            </span>
                        </a>
                    @endforeach

                </nav>

                <!-- Usuário -->
                <div class="border-t border-blue-800 p-2 flex-shrink-0">
                    <button @click="userOpen = !userOpen"
                            :title="sidebarOpen ? '' : '{{ Auth::user()->name }}'"
                            class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-blue-200 hover:bg-blue-800 hover:text-white transition-colors duration-150">
                        @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                            <img class="h-7 w-7 rounded-full object-cover flex-shrink-0 ring-2 ring-blue-700"
                                 src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                        @else
                            <div class="h-7 w-7 rounded-full bg-blue-600 flex items-center justify-center flex-shrink-0 ring-2 ring-blue-700">
                                <span class="text-white text-xs font-bold leading-none">{{ mb_substr(Auth::user()->name, 0, 1) }}</span>
                            </div>
                        @endif
                        <span class="text-sm whitespace-nowrap flex-1 text-left transition-all duration-300"
                              :class="sidebarOpen ? 'opacity-100 max-w-xs' : 'opacity-0 max-w-0 overflow-hidden'">
                            {{ Auth::user()->name }}
                        </span>
                        <svg class="h-4 w-4 flex-shrink-0 transition-all duration-300"
                             :class="[sidebarOpen ? 'opacity-100' : 'opacity-0 max-w-0', userOpen ? 'rotate-180' : '']"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
                        </svg>
                    </button>

                    <!-- Popup do usuário -->
                    <div x-show="userOpen" @click.away="userOpen = false"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 transform -translate-y-2"
                         x-transition:enter-end="opacity-100 transform translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         class="absolute bottom-24 left-2 right-2 bg-white rounded-xl border border-gray-200 shadow-2xl z-50 overflow-hidden"
                         style="display:none">
                        <div class="px-4 py-3 bg-blue-50 border-b border-gray-100">
                            <p class="text-gray-800 text-xs font-semibold truncate">{{ Auth::user()->name }}</p>
                            <p class="text-gray-500 text-xs truncate mt-0.5">{{ Auth::user()->email }}</p>
                        </div>
                        <div class="p-1.5 space-y-0.5">
                            <a href="{{ route('profile.show') }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                Meu Perfil
                            </a>
                            @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                                <a href="{{ route('api-tokens.index') }}"
                                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                    </svg>
                                    API Tokens
                                </a>
                            @endif
                            <div class="border-t border-gray-100 my-1"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm text-red-600 hover:bg-red-50 transition-colors">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    Sair
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Toggle -->
                <div class="border-t border-blue-800 p-2 flex-shrink-0">
                    <button @click="toggleSidebar()"
                            :title="sidebarOpen ? '' : 'Expandir menu'"
                            class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-blue-300 hover:bg-blue-800 hover:text-white transition-colors duration-150"
                            :class="sidebarOpen ? '' : 'justify-center'">
                        <svg class="h-5 w-5 flex-shrink-0 transition-transform duration-300"
                             :class="sidebarOpen ? '' : 'rotate-180'"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                        </svg>
                        <span class="text-sm whitespace-nowrap transition-all duration-300"
                              :class="sidebarOpen ? 'opacity-100 max-w-xs' : 'opacity-0 max-w-0 overflow-hidden'">
                            Recolher menu
                        </span>
                    </button>
                </div>

            </aside>
            <!-- ══════════════════════════════════ FIM SIDEBAR -->

            <!-- Conteúdo principal -->
            <div class="flex-1 min-w-0 min-h-screen bg-gray-100 transition-all duration-300"
                 :class="sidebarOpen ? 'ml-56' : 'ml-16'">

                @if (isset($header))
                    <header class="bg-white shadow-sm">
                        <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endif

                <main>
                    {{ $slot }}
                </main>
            </div>

        </div>

        @stack('modals')

        @livewireScripts
        <script src="{{ mix('js/app.js') }}"></script>
    </body>
</html>
