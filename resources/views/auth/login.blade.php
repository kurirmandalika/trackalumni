<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — TrackAlumni</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter'], mono: ['JetBrains Mono'] },
                    colors: {
                        matcha: { 50:'#F1F4F2', 100:'#E8EDEA', 200:'#C9D4CD', 300:'#9EB0A5', 400:'#6B8578', 500:'#385144', 600:'#2E4238', 700:'#253429', 800:'#1B2620', 900:'#121915' },
                        milk: { 50:'#FDFCFB', 100:'#F8F5F2', 200:'#EFEAE3', 300:'#E5E0DA', 400:'#CFC8BF' },
                        ink: { primary:'#1F2A24', secondary:'#5A6660', muted:'#8B9590' }
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background: #F8F5F2; color: #1F2A24; }
        [x-cloak] { display: none !important; }
        ::selection { background: #385144; color: #F8F5F2; }
    </style>
</head>
<body class="h-full antialiased">

<div class="min-h-full grid lg:grid-cols-2">

    {{-- LEFT: FORM --}}
    <div class="flex flex-col justify-center px-6 py-12 lg:px-20 bg-milk-100">
        <div class="mx-auto w-full max-w-md">

            <div class="flex items-center gap-3 mb-12">
                <div class="flex h-10 w-10 items-center justify-center rounded-md bg-matcha-500 text-milk-100 font-semibold tracking-tight">TA</div>
                <div>
                    <div class="text-sm font-semibold text-ink-primary tracking-tight">TrackAlumni</div>
                    <div class="text-[10px] text-ink-muted uppercase tracking-[0.15em] font-medium">Analytics Platform</div>
                </div>
            </div>

            <div class="mb-8">
                <h1 class="text-[28px] leading-tight font-semibold text-ink-primary tracking-tight mb-2">Selamat datang kembali.</h1>
                <p class="text-ink-secondary text-sm">Masuk untuk mengakses sistem tracking alumni.</p>
            </div>

            @if($errors->any())
                <div class="mb-6 rounded-md bg-red-50 border border-red-200 p-3">
                    <div class="flex items-start gap-2.5">
                        <svg class="h-4 w-4 text-red-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M5 19h14a2 2 0 001.84-2.75L13.74 4a2 2 0 00-3.48 0L3.16 16.25A2 2 0 005 19z"/>
                        </svg>
                        <div>
                            <p class="text-sm font-medium text-red-900">Masuk gagal</p>
                            <ul class="mt-0.5 text-xs text-red-700 space-y-0.5">
                                @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            @if(session('success'))
                <div class="mb-6 rounded-md bg-matcha-50 border border-matcha-200 p-3 text-sm text-matcha-700">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-ink-primary mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" autofocus required
                           class="w-full rounded-md border border-milk-400 bg-white px-3.5 py-2.5 text-sm text-ink-primary placeholder:text-ink-muted focus:border-matcha-500 focus:ring-2 focus:ring-matcha-500/15 focus:outline-none transition"
                           placeholder="nama@domain.com">
                </div>

                <div>
                    <label class="block text-sm font-medium text-ink-primary mb-1.5">Kata sandi</label>
                    <div class="relative" x-data="{ show: false }">
                        <input :type="show ? 'text' : 'password'" name="password" required
                               class="w-full rounded-md border border-milk-400 bg-white px-3.5 py-2.5 pr-11 text-sm text-ink-primary placeholder:text-ink-muted focus:border-matcha-500 focus:ring-2 focus:ring-matcha-500/15 focus:outline-none transition"
                               placeholder="Masukkan kata sandi">
                        <button type="button" @click="show=!show" class="absolute right-3 top-1/2 -translate-y-1/2 text-ink-muted hover:text-ink-primary transition">
                            <svg x-show="!show" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg x-show="show" x-cloak class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <label class="flex items-center gap-2 cursor-pointer select-none">
                    <input type="checkbox" name="remember" class="rounded border-milk-400 text-matcha-500 focus:ring-matcha-500/20">
                    <span class="text-sm text-ink-secondary">Ingat saya selama 30 hari</span>
                </label>

                <button type="submit"
                        class="w-full rounded-md bg-matcha-500 hover:bg-matcha-600 active:bg-matcha-700 px-4 py-2.5 text-sm font-medium text-milk-100 transition">
                    Masuk
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-milk-300">
                <div class="flex items-start gap-2.5">
                    <svg class="h-4 w-4 text-ink-muted flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div class="text-[12px] text-ink-secondary leading-relaxed">
                        Data dalam sistem ini bersifat <span class="text-ink-primary font-medium">rahasia</span> dan hanya untuk <span class="text-ink-primary font-medium">kepentingan pembelajaran</span>. Dilarang menyebarluaskan untuk kepentingan apapun.
                    </div>
                </div>
            </div>

            <p class="mt-10 text-center text-[11px] text-ink-muted tracking-wide">
                © {{ date('Y') }} TrackAlumni · Tugas Mata Kuliah
            </p>
        </div>
    </div>

    {{-- RIGHT: HERO --}}
    <div class="hidden lg:block relative overflow-hidden bg-matcha-500">
        <div class="absolute inset-0" style="background-image: radial-gradient(circle at 20% 30%, rgba(201,212,205,0.15) 0%, transparent 50%), radial-gradient(circle at 80% 70%, rgba(158,176,165,0.1) 0%, transparent 50%);"></div>

        <div class="relative flex flex-col justify-center h-full px-16 text-milk-100">
            <div class="inline-flex items-center gap-2 rounded-full bg-milk-100/10 backdrop-blur px-3 py-1 w-fit mb-10 ring-1 ring-milk-100/20">
                <span class="h-1.5 w-1.5 rounded-full bg-matcha-200"></span>
                <span class="text-[11px] font-medium uppercase tracking-[0.15em]">Live Platform</span>
            </div>

            <h2 class="text-[44px] font-semibold leading-[1.1] tracking-tight mb-6">
                Sistem pelacakan<br>alumni
            </h2>

            <p class="text-base text-matcha-100 mb-12 max-w-md leading-relaxed">
                Kelola lebih dari 140.000 data alumni dalam satu platform terintegrasi. Cari, filter, dan analisa dengan efisien.
            </p>

            <div class="grid grid-cols-2 gap-3 max-w-md">
                @php
                    $features = [
                        ['140K+', 'Data Alumni'],
                        ['8', 'Kategori Tracking'],
                        ['Real-time', 'Search & Filter'],
                        ['Supabase', 'Cloud Database'],
                    ];
                @endphp
                @foreach($features as $f)
                    <div class="rounded-md bg-milk-100/8 backdrop-blur p-4 ring-1 ring-milk-100/15">
                        <div class="text-xl font-semibold tracking-tight">{{ $f[0] }}</div>
                        <div class="text-xs text-matcha-100 mt-0.5">{{ $f[1] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

</body>
</html>
