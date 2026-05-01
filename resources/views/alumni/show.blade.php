@extends('layouts.app')

@section('title', 'Detail Alumni')
@section('heading', 'Detail Alumni')

@section('content')

@php
    $nama = $data['nama'] ?? '—';
    $initial = strtoupper(substr($nama, 0, 1));
    $status = strtolower($data['status_kerja'] ?? '');
    $badgeColor = match(true) {
        str_contains($status, 'pns') => 'matcha-500',
        str_contains($status, 'swasta') => 'matcha-700',
        str_contains($status, 'wirausaha') => 'matcha-600',
        default => 'milk-400',
    };
    $tracking = strtolower($data['status_tracking'] ?? '');
    $tracked = str_contains($tracking, 'sudah');
    $trackingPercent = $data['_tracking_percent'] ?? 0;
    $trackingMissing = $data['_tracking_missing'] ?? [];
@endphp

{{-- Breadcrumb --}}
<nav class="flex items-center gap-2 text-sm text-ink-muted mb-6">
    <a href="{{ route('alumni.index') }}" class="hover:text-matcha-600 transition inline-flex items-center gap-1.5">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali ke Data Alumni
    </a>
</nav>

{{-- Profile Header --}}
<div class="relative overflow-hidden rounded-lg bg-matcha-500 p-8 mb-6 text-milk-100 shadow-lg">
    <div class="absolute inset-0 opacity-20 bg-gradient-to-br from-matcha-700 to-matcha-400 rounded-lg"></div>

    <div class="relative flex flex-col md:flex-row md:items-center gap-6">
        <div class="flex h-24 w-24 items-center justify-center rounded-lg bg-matcha-700 text-milk-100 text-6xl font-bold flex-shrink-0">
            {{ $initial }}
        </div>

        <div class="flex-1 min-w-0">
            <div class="flex flex-wrap items-center gap-3 mb-2">
                @if($data['status_kerja'] ?? null)
                    <span class="inline-flex items-center rounded-full bg-matcha-100 px-3 py-1 text-xs font-semibold text-matcha-700 ring-1 ring-matcha-300">
                        {{ $data['status_kerja'] }}
                    </span>
                @endif
                @if($tracked)
                    <span class="inline-flex items-center gap-1 rounded-full bg-matcha-600 px-3 py-1 text-xs font-semibold text-milk-100 ring-1 ring-matcha-700">
                        Sudah Dilacak
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 rounded-full bg-milk-200 px-3 py-1 text-xs font-semibold text-ink-muted ring-1 ring-milk-300">
                        Belum Dilacak
                    </span>
                @endif
            </div>
            <h1 class="text-3xl font-extrabold truncate">{{ $nama }}</h1>
            <p class="text-matcha-200 mt-1">
                @if($data['posisi'] ?? null)
                    {{ $data['posisi'] }}@if($data['tempat_kerja'] ?? null) · {{ $data['tempat_kerja'] }}@endif
                @elseif($data['tempat_kerja'] ?? null)
                    {{ $data['tempat_kerja'] }}
                @else
                    {{ $data['prodi'] ?? 'Alumni' }}
                @endif
            </p>
            <div class="flex flex-wrap gap-4 mt-3 text-sm text-matcha-200">
                @if($data['nim'] ?? null)
                    <span class="inline-flex items-center gap-2 font-mono">
                        NIM: {{ $data['nim'] }}
                    </span>
                @endif
                @if($data['tahun_masuk'] ?? null)
                    <span class="inline-flex items-center gap-2">
                        Masuk {{ $data['tahun_masuk'] }}
                    </span>
                @endif
            </div>
        </div>

        @if(auth()->user()->isAdmin())
        <div class="flex gap-2">
            <a href="{{ route('alumni.edit', $data['id']) }}"
               class="inline-flex items-center gap-2 rounded-md bg-milk-100 bg-opacity-20 px-4 py-2 text-sm font-semibold text-milk-100 hover:bg-opacity-30 transition">
                Edit
            </a>
            <form method="POST" action="{{ route('alumni.destroy', $data['id']) }}" onsubmit="return confirm('Hapus data {{ addslashes($nama) }}?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-2 rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-milk-100 hover:bg-red-700 transition">
                    Hapus
                </button>
            </form>
        </div>
        @endif
    </div>
</div>

{{-- Content Grid --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Main Column --}}
    <div class="lg:col-span-2 space-y-6">

        {{-- Academic Info --}}
        <section class="bg-white rounded-lg border border-milk-300 p-6">
            <h3 class="text-lg font-semibold text-ink-primary mb-3">Informasi Akademik</h3>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-sm text-ink-secondary">
                <div>
                    <dt class="font-semibold text-ink-primary">NIM</dt>
                    <dd>{{ $data['nim'] ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="font-semibold text-ink-primary">Tahun Masuk</dt>
                    <dd>{{ $data['tahun_masuk'] ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="font-semibold text-ink-primary">Tanggal Lulus</dt>
                    <dd>{{ $data['tanggal_lulus'] ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="font-semibold text-ink-primary">Fakultas</dt>
                    <dd>{{ $data['fakultas'] ?? '—' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="font-semibold text-ink-primary">Program Studi</dt>
                    <dd>{{ $data['prodi'] ?? '—' }}</dd>
                </div>
            </dl>
        </section>

        {{-- Work Info --}}
        <section class="bg-white rounded-lg border border-milk-300 p-6">
            <h3 class="text-lg font-semibold text-ink-primary mb-3">Informasi Pekerjaan</h3>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-sm text-ink-secondary">
                <div>
                    <dt class="font-semibold text-ink-primary">Status Kerja</dt>
                    <dd>{{ $data['status_kerja'] ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="font-semibold text-ink-primary">Posisi / Jabatan</dt>
                    <dd>{{ $data['posisi'] ?? '—' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="font-semibold text-ink-primary">Tempat Kerja</dt>
                    <dd>{{ $data['tempat_kerja'] ?? '—' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="font-semibold text-ink-primary">Alamat Kerja</dt>
                    <dd>{{ $data['alamat_kerja'] ?? '—' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="font-semibold text-ink-primary">Sosmed Perusahaan</dt>
                    <dd>
                        @if($data['sosmed_perusahaan'] && filter_var($data['sosmed_perusahaan'], FILTER_VALIDATE_URL))
                            <a href="{{ $data['sosmed_perusahaan'] }}" target="_blank" rel="noopener" class="text-matcha-600 hover:underline break-all">
                                {{ $data['sosmed_perusahaan'] }}
                            </a>
                        @else
                            {{ $data['sosmed_perusahaan'] ?? '—' }}
                        @endif
                    </dd>
                </div>
            </dl>
        </section>
    </div>

    {{-- Sidebar --}}
    <aside class="space-y-6">

        {{-- Contact --}}
        <section class="bg-white rounded-lg border border-milk-300 p-6">
            <h3 class="text-lg font-semibold text-ink-primary mb-3">Kontak</h3>
            <dl class="text-sm text-ink-secondary space-y-4">
                <div>
                    <dt class="font-semibold text-ink-primary">Email</dt>
                    <dd>
                        @if($data['email'])
                            <a href="mailto:{{ $data['email'] }}" class="text-matcha-600 hover:underline break-all">{{ $data['email'] }}</a>
                        @else
                            —
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="font-semibold text-ink-primary">No HP</dt>
                    <dd>
                        @if($data['no_hp'])
                            <a href="tel:{{ $data['no_hp'] }}" class="text-matcha-600 hover:underline font-mono">{{ $data['no_hp'] }}</a>
                        @else
                            —
                        @endif
                    </dd>
                </div>
            </dl>
        </section>

        {{-- Social Media --}}
        <section class="bg-white rounded-lg border border-milk-300 p-6">
            <h3 class="text-lg font-semibold text-ink-primary mb-3">Media Sosial</h3>
            <div class="space-y-3">
                @foreach(['linkedin' => 'LinkedIn', 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'tiktok' => 'TikTok'] as $field => $label)
                    @if(!empty($data[$field]))
                        @php $url = $data[$field]; @endphp
                        <a href="{{ filter_var($url, FILTER_VALIDATE_URL) ? $url : '#' }}" target="_blank" rel="noopener" class="block rounded-md bg-milk-100 px-4 py-2 text-matcha-600 hover:bg-milk-200 transition break-all">
                            {{ $label }}: {{ $url }}
                        </a>
                    @endif
                @endforeach
                @if(empty($data['linkedin']) && empty($data['instagram']) && empty($data['facebook']) && empty($data['tiktok']))
                    <p class="text-ink-muted text-sm italic">Belum ada data media sosial</p>
                @endif
            </div>
        </section>

        {{-- Tracking Status --}}
        <section class="rounded-lg p-6 {{ $tracked ? 'bg-matcha-100 border border-matcha-300' : 'bg-milk-100 border border-milk-300' }}">
            <h3 class="text-lg font-semibold mb-2 {{ $tracked ? 'text-matcha-700' : 'text-ink-muted' }}">Status Tracking</h3>
            <p class="text-sm {{ $tracked ? 'text-matcha-800' : 'text-ink-secondary' }}">
                {{ $tracked ? 'Data sudah lengkap dilacak.' : 'Data belum lengkap dilacak.' }}
            </p>
            <div class="mt-4">
                <div class="flex items-center justify-between text-xs mb-1.5">
                    <span class="{{ $tracked ? 'text-matcha-800' : 'text-ink-secondary' }}">Kelengkapan 8 poin</span>
                    <span class="font-mono {{ $tracked ? 'text-matcha-800' : 'text-ink-primary' }}">{{ $trackingPercent }}%</span>
                </div>
                <div class="h-2 w-full rounded-full bg-white/70 overflow-hidden">
                    <div class="h-full rounded-full {{ $trackingPercent === 100 ? 'bg-matcha-500' : 'bg-amber-500' }}" style="width: {{ min($trackingPercent, 100) }}%"></div>
                </div>
            </div>
            @if(count($trackingMissing) > 0)
                <div class="mt-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-ink-muted mb-2">Data kurang</p>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach($trackingMissing as $label)
                            <span class="rounded-full bg-white px-2 py-0.5 text-[11px] text-ink-secondary ring-1 ring-milk-300">{{ $label }}</span>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>
    </aside>
</div>

{{-- Privacy Notice --}}
<div class="mt-6 rounded-lg bg-milk-100 border border-milk-300 p-4 text-sm text-ink-secondary">
    Data ini bersifat <strong class="text-ink-primary">rahasia</strong> dan hanya untuk kepentingan pembelajaran. Dilarang disebarluaskan.
</div>

@endsection
