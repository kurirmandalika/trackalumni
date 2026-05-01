@extends('layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')

{{-- HERO --}}
<div class="relative overflow-hidden rounded-lg bg-matcha-500 p-8 mb-8 text-milk-100">
    <div class="absolute inset-0 opacity-40" style="background-image: radial-gradient(circle at 80% 20%, rgba(201,212,205,0.15) 0%, transparent 50%);"></div>

    <div class="relative flex flex-col md:flex-row md:items-end md:justify-between gap-6">
        <div>
            <div class="inline-flex items-center gap-2 rounded-full bg-milk-100/10 backdrop-blur px-3 py-1 ring-1 ring-milk-100/20 mb-4">
                <span class="h-1.5 w-1.5 rounded-full bg-matcha-200"></span>
                <span class="text-[11px] font-medium uppercase tracking-[0.15em]">Live Data</span>
            </div>
            <h2 class="text-[28px] font-semibold tracking-tight mb-2">Halo, {{ auth()->user()->name }}.</h2>
            <p class="text-matcha-100 max-w-xl text-sm leading-relaxed">
                Pantau dan kelola <span class="font-semibold text-milk-100">{{ number_format($stats['total'] ?? 0, 0, ',', '.') }}</span> data alumni dari satu tempat.
            </p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('alumni.index') }}" class="inline-flex items-center gap-2 rounded-md bg-milk-100/10 backdrop-blur px-4 py-2.5 ring-1 ring-milk-100/20 text-sm font-medium hover:bg-milk-100/15 transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Lihat Data
            </a>
            @if(auth()->user()->isAdmin())
            <a href="{{ route('alumni.create') }}" class="inline-flex items-center gap-2 rounded-md bg-milk-100 text-matcha-600 px-4 py-2.5 text-sm font-medium hover:bg-white transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Tambah Alumni
            </a>
            @endif
        </div>
    </div>
</div>

{{-- STATS CARDS --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @php
        $cards = [
            ['label' => 'Total Alumni',    'value' => $stats['total'] ?? 0],
            ['label' => 'Status PNS',      'value' => $stats['pns'] ?? 0],
            ['label' => 'Status Swasta',   'value' => $stats['swasta'] ?? 0],
            ['label' => 'Status Wirausaha','value' => $stats['wirausaha'] ?? 0],
        ];
        $total = $stats['total'] ?? 0;
    @endphp

    @foreach($cards as $i => $c)
        @php $pct = $total > 0 && $i > 0 ? round(($c['value'] / $total) * 100, 1) : null; @endphp
        <div class="bg-white rounded-lg border border-milk-300 p-5 hover:border-milk-400 transition">
            <p class="text-[11px] font-semibold uppercase tracking-[0.12em] text-ink-muted">{{ $c['label'] }}</p>
            <p class="text-[28px] font-semibold tracking-tight text-ink-primary mt-2">{{ number_format($c['value'], 0, ',', '.') }}</p>
            @if($pct !== null)
                <div class="mt-4">
                    <div class="flex items-center justify-between text-[11px] text-ink-muted mb-1.5">
                        <span>Persentase</span>
                        <span class="font-mono text-ink-secondary">{{ $pct }}%</span>
                    </div>
                    <div class="h-1 w-full rounded-full bg-milk-200 overflow-hidden">
                        <div class="h-full rounded-full bg-matcha-500" style="width: {{ min($pct, 100) }}%"></div>
                    </div>
                </div>
            @else
                <p class="text-[11px] text-ink-muted mt-4">Tersimpan di Supabase</p>
            @endif
        </div>
    @endforeach
</div>

{{-- TRACKING + STATUS KERJA --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-8">

    <div class="lg:col-span-2 bg-white rounded-lg border border-milk-300 p-6">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="text-sm font-semibold text-ink-primary tracking-tight">Status Tracking</h3>
                <p class="text-xs text-ink-muted mt-0.5">Progres pelacakan data alumni</p>
            </div>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-matcha-50 px-2.5 py-1 text-[11px] font-medium text-matcha-700 ring-1 ring-matcha-200">
                <span class="h-1.5 w-1.5 rounded-full bg-matcha-500"></span>
                Live
            </span>
        </div>

        @php
            $tracked = $stats['complete'] ?? ($stats['tracked'] ?? 0);
            $belumTracked = $stats['incomplete'] ?? ($stats['belum_tracked'] ?? 0);
            $trackedPct = $total > 0 ? round(($tracked / $total) * 100, 1) : 0;
        @endphp

        <div class="mb-5">
            <div class="flex items-end justify-between mb-2">
                <div>
                    <p class="text-[32px] font-semibold tracking-tight text-ink-primary leading-none">
                        {{ $trackedPct }}<span class="text-lg text-ink-muted">%</span>
                    </p>
                    <p class="text-xs text-ink-muted mt-1.5">{{ number_format($tracked, 0, ',', '.') }} dari {{ number_format($total, 0, ',', '.') }} alumni lengkap 8 poin</p>
                </div>
                <div class="text-right">
                    <p class="text-[10px] uppercase tracking-[0.12em] text-ink-muted font-medium">Belum Lengkap</p>
                    <p class="text-base font-semibold text-ink-primary mt-0.5">{{ number_format($belumTracked, 0, ',', '.') }}</p>
                </div>
            </div>
            <div class="h-2 w-full rounded-full bg-milk-200 overflow-hidden">
                <div class="h-full rounded-full bg-matcha-500 transition-all" style="width: {{ $trackedPct }}%"></div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3 pt-5 border-t border-milk-200">
            <div>
                <p class="text-[11px] uppercase tracking-[0.12em] text-ink-muted font-medium">Lengkap 8 Poin</p>
                <p class="text-lg font-semibold text-ink-primary mt-1">{{ number_format($tracked, 0, ',', '.') }}</p>
            </div>
            <div>
                <p class="text-[11px] uppercase tracking-[0.12em] text-ink-muted font-medium">Belum Lengkap</p>
                <p class="text-lg font-semibold text-ink-primary mt-1">{{ number_format($belumTracked, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg border border-milk-300 p-6">
        <h3 class="text-sm font-semibold text-ink-primary tracking-tight">Status Kerja</h3>
        <p class="text-xs text-ink-muted mt-0.5 mb-5">Distribusi pekerjaan alumni</p>

        @php
            $kerjaItems = [
                ['label' => 'PNS',       'value' => $stats['pns'] ?? 0],
                ['label' => 'Swasta',    'value' => $stats['swasta'] ?? 0],
                ['label' => 'Wirausaha', 'value' => $stats['wirausaha'] ?? 0],
                ['label' => 'Belum Isi', 'value' => $stats['belum_kerja'] ?? 0],
            ];
        @endphp

        <div class="space-y-4">
            @foreach($kerjaItems as $k)
                @php $pct = $total > 0 ? round(($k['value'] / $total) * 100, 1) : 0; @endphp
                <div>
                    <div class="flex items-center justify-between text-sm mb-1.5">
                        <span class="text-ink-primary font-medium">{{ $k['label'] }}</span>
                        <span class="text-ink-muted text-xs font-mono">{{ number_format($k['value'], 0, ',', '.') }} · {{ $pct }}%</span>
                    </div>
                    <div class="h-1.5 w-full rounded-full bg-milk-200 overflow-hidden">
                        <div class="h-full rounded-full bg-matcha-500" style="width: {{ min($pct, 100) }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- COMPLIANCE --}}
<div class="bg-white rounded-lg border border-milk-300 p-6 mb-8">
    <div class="flex items-start justify-between mb-5">
        <div>
            <h3 class="text-sm font-semibold text-ink-primary tracking-tight">Kategori Data Tracking</h3>
            <p class="text-xs text-ink-muted mt-0.5">8 kolom data yang dikumpulkan sesuai instruksi tugas</p>
        </div>
        <span class="inline-flex items-center gap-1.5 rounded-full bg-matcha-50 px-2.5 py-1 text-[11px] font-semibold text-matcha-700 ring-1 ring-matcha-200">
            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            Complete
        </span>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        @php
            $fields = [
                ['Sosmed',            'LinkedIn, IG, FB, TikTok'],
                ['Email',             'Alamat email alumni'],
                ['No HP',             'Kontak telepon'],
                ['Tempat Kerja',      'Perusahaan / instansi'],
                ['Alamat Kerja',      'Lokasi kantor'],
                ['Posisi',            'Jabatan saat ini'],
                ['Status Kerja',      'PNS / Swasta / Wirausaha'],
                ['Sosmed Perusahaan', 'Akun sosmed tempat kerja'],
            ];
        @endphp
        @foreach($fields as $i => $f)
            <div class="rounded-md border border-milk-200 bg-milk-50 p-3 hover:border-milk-300 transition">
                <div class="flex items-center gap-2 mb-1">
                    <div class="flex h-5 w-5 items-center justify-center rounded-full bg-matcha-500 text-milk-100 text-[10px] font-semibold font-mono">{{ $i+1 }}</div>
                    <p class="text-sm font-semibold text-ink-primary">{{ $f[0] }}</p>
                </div>
                <p class="text-xs text-ink-muted pl-7 leading-relaxed">{{ $f[1] }}</p>
            </div>
        @endforeach
    </div>
</div>

{{-- PRIVACY --}}
<div class="rounded-lg bg-milk-100 border border-milk-300 p-5">
    <div class="flex items-start gap-4">
        <div class="flex h-10 w-10 items-center justify-center rounded-md bg-white border border-milk-300 flex-shrink-0">
            <svg class="h-5 w-5 text-matcha-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
        </div>
        <div>
            <p class="font-semibold text-ink-primary mb-1 tracking-tight">Pemberitahuan Privasi Data</p>
            <p class="text-sm text-ink-secondary leading-relaxed">
                Data alumni di sistem ini bersifat <span class="text-ink-primary font-medium">rahasia</span> dan hanya untuk <span class="text-ink-primary font-medium">kepentingan pembelajaran akademis</span>. Dilarang menyebarluaskan, menyalin, atau menggunakan data ini untuk kepentingan apapun di luar konteks tugas mata kuliah. Semua akses tercatat dengan akun: <span class="font-mono text-ink-primary">{{ auth()->user()->email }}</span>
            </p>
        </div>
    </div>
</div>

@endsection
