<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Track Alumni') — {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui'],
                        mono: ['JetBrains Mono', 'ui-monospace'],
                    },
                    colors: {
                        matcha: {
                            50:'#F1F4F2', 100:'#E8EDEA', 200:'#C9D4CD', 300:'#9EB0A5',
                            400:'#6B8578', 500:'#385144', 600:'#2E4238', 700:'#253429',
                            800:'#1B2620', 900:'#121915'
                        },
                        milk: {
                            50:'#FDFCFB', 100:'#F8F5F2', 200:'#EFEAE3',
                            300:'#E5E0DA', 400:'#CFC8BF'
                        },
                        ink: {
                            primary:'#1F2A24', secondary:'#5A6660', muted:'#8B9590'
                        }
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; background: #F8F5F2; color: #1F2A24; }
        [x-cloak] { display: none !important; }
        html, body { height: 100%; }
        ::selection { background: #385144; color: #F8F5F2; }
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #CFC8BF; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #8B9590; }
    </style>

    @stack('head')
</head>
<body class="antialiased" x-data="{ sidebarOpen: false }">

<div class="flex min-h-screen">

    {{-- SIDEBAR --}}
    <aside class="fixed lg:static inset-y-0 left-0 z-40 w-64 bg-white border-r border-milk-300 flex flex-col transform transition-transform lg:transform-none"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">

        <div class="flex h-16 items-center gap-3 px-6 border-b border-milk-300 flex-shrink-0">
            <div class="flex h-9 w-9 items-center justify-center rounded-md bg-matcha-500 text-milk-100 font-semibold text-sm tracking-tight">TA</div>
            <div>
                <div class="font-semibold text-ink-primary leading-tight tracking-tight">TrackAlumni</div>
                <div class="text-[10px] text-ink-muted uppercase tracking-[0.15em] font-medium">Analytics</div>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-4">
            <div class="text-[10px] font-semibold text-ink-muted uppercase tracking-[0.15em] px-3 pb-2">Menu</div>

            @php
                $nav = [
                    ['label' => 'Dashboard', 'route' => 'dashboard', 'url' => route('dashboard'),
                     'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3v-6h6v6h3a1 1 0 001-1V10"/>'],
                    ['label' => 'Data Alumni', 'route' => 'alumni.index', 'url' => route('alumni.index'),
                     'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-5.13a4 4 0 11-8 0 4 4 0 018 0zm6 3a3 3 0 11-6 0 3 3 0 016 0z"/>'],
                    ['label' => 'Statistik', 'route' => 'statistik', 'url' => route('statistik'),
                     'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18M7 15l4-4 4 4 6-6"/>'],
                ];
            @endphp

            <div class="space-y-0.5">
                @foreach($nav as $item)
                    @php $active = request()->routeIs($item['route']) || ($item['route']==='alumni.index' && request()->routeIs('alumni.*')); @endphp
                    <a href="{{ $item['url'] }}"
                       class="group flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium transition
                              {{ $active ? 'bg-matcha-500 text-milk-100' : 'text-ink-secondary hover:bg-milk-100 hover:text-ink-primary' }}">
                        <svg class="h-4 w-4 {{ $active ? 'text-milk-100' : 'text-ink-muted group-hover:text-ink-primary' }}"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            {!! $item['icon'] !!}
                        </svg>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>

            @auth
                @if(auth()->user()->isAdmin())
                    <div class="pt-6 mt-6 border-t border-milk-200">
                        <div class="text-[10px] font-semibold text-ink-muted uppercase tracking-[0.15em] px-3 pb-2">Admin</div>
                        <a href="{{ route('alumni.create') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium text-ink-secondary hover:bg-milk-100 hover:text-ink-primary transition">
                            <svg class="h-4 w-4 text-ink-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                            </svg>
                            Tambah Alumni
                        </a>
                    </div>
                @endif
            @endauth
        </nav>

        <div class="p-3 border-t border-milk-300 flex-shrink-0">
            <div class="rounded-md bg-milk-100 border border-milk-300 p-3">
                <div class="flex items-start gap-2">
                    <svg class="h-4 w-4 text-matcha-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    <p class="text-[11px] leading-relaxed text-ink-secondary">
                        Data rahasia untuk <strong class="text-ink-primary">kepentingan pembelajaran</strong>. Dilarang disebarluaskan.
                    </p>
                </div>
            </div>
        </div>
    </aside>

    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen=false"
         class="fixed inset-0 z-30 bg-ink-primary/40 lg:hidden"
         x-transition.opacity></div>

    {{-- MAIN --}}
    <div class="flex-1 flex flex-col min-w-0">

        <header class="sticky top-0 z-20 bg-milk-100/95 backdrop-blur border-b border-milk-300">
            <div class="flex h-16 items-center justify-between px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen=true" class="lg:hidden p-2 -ml-2 rounded-md hover:bg-milk-200 transition">
                        <svg class="h-5 w-5 text-ink-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <h1 class="text-base font-semibold text-ink-primary tracking-tight">@yield('heading', 'Dashboard')</h1>
                </div>

                @auth
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center gap-2.5 py-1.5 px-2 rounded-md hover:bg-milk-200 transition">
                        <div class="h-7 w-7 rounded-md bg-matcha-500 flex items-center justify-center text-milk-100 text-xs font-semibold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div class="hidden sm:block text-left">
                            <div class="text-sm font-medium text-ink-primary leading-tight">{{ auth()->user()->name }}</div>
                            <div class="text-[10px] text-ink-muted uppercase tracking-[0.12em]">{{ auth()->user()->role }}</div>
                        </div>
                        <svg class="h-3.5 w-3.5 text-ink-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="open" x-cloak @click.outside="open=false"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="absolute right-0 top-full mt-2 w-60 rounded-md bg-white border border-milk-300 shadow-lg py-1.5 z-50 origin-top-right">
                        <div class="px-3 py-2 border-b border-milk-200">
                            <div class="text-sm font-medium text-ink-primary truncate">{{ auth()->user()->name }}</div>
                            <div class="text-xs text-ink-muted truncate font-mono">{{ auth()->user()->email }}</div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="block">
                            @csrf
                            <button type="submit" class="w-full text-left px-3 py-2 text-sm text-ink-primary hover:bg-milk-100 flex items-center gap-2 transition">
                                <svg class="h-4 w-4 text-ink-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
                @endauth
            </div>
        </header>

        @if(session('success') || session('error'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4500)"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="fixed top-20 right-4 z-50 max-w-md">
                @if(session('success'))
                    <div class="flex items-start gap-3 bg-white border border-matcha-200 shadow-lg rounded-md p-4">
                        <div class="flex-shrink-0 h-8 w-8 rounded-md bg-matcha-500 flex items-center justify-center">
                            <svg class="h-4 w-4 text-milk-100" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div class="flex-1"><p class="text-sm font-medium text-ink-primary">{{ session('success') }}</p></div>
                        <button @click="show=false" class="text-ink-muted hover:text-ink-primary transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="flex items-start gap-3 bg-white border border-red-200 shadow-lg rounded-md p-4">
                        <div class="flex-shrink-0 h-8 w-8 rounded-md bg-red-500 flex items-center justify-center">
                            <svg class="h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </div>
                        <div class="flex-1"><p class="text-sm font-medium text-ink-primary">{{ session('error') }}</p></div>
                        <button @click="show=false" class="text-ink-muted hover:text-ink-primary transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                @endif
            </div>
        @endif

        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            @yield('content')
        </main>

        <footer class="py-5 text-center text-xs text-ink-muted border-t border-milk-300 bg-milk-50">
            <div class="max-w-7xl mx-auto px-4">
                <span>© {{ date('Y') }} TrackAlumni</span>
                <span class="mx-2 text-milk-400">·</span>
                <span>Akses sebagai <span class="font-mono text-ink-secondary">{{ auth()->user()->email ?? '—' }}</span></span>
            </div>
        </footer>
    </div>
</div>

@stack('scripts')
</body>
</html>
