@extends('layouts.app')

@section('title', 'Data Alumni')
@section('heading', 'Data Alumni')

@section('content')

{{-- HEADER --}}
<div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-6">
    <div>
        <div class="inline-flex items-center gap-2 rounded-full bg-matcha-50 px-3 py-1 text-[11px] font-medium text-matcha-700 ring-1 ring-matcha-200 mb-3">
            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-5.13a4 4 0 11-8 0 4 4 0 018 0zm6 3a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span class="font-mono">{{ number_format($alumni->total(), 0, ',', '.') }}</span> Alumni
        </div>
        <h2 class="text-2xl font-semibold text-ink-primary tracking-tight">Data Tracking Alumni</h2>
        <p class="text-ink-secondary mt-1 text-sm">Cari, filter, dan kelola data alumni</p>
    </div>

    <div class="flex gap-2">
        @if(auth()->user()->isAdmin())
        <a href="{{ route('alumni.export', request()->query()) }}"
           class="inline-flex items-center gap-2 rounded-md border border-milk-400 bg-white px-4 py-2 text-sm font-medium text-ink-secondary hover:bg-milk-100 transition">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0l4-4m-4 4l-4-4M5 21h14"/>
            </svg>
            Export CSV
        </a>
        <a href="{{ route('alumni.create') }}"
           class="inline-flex items-center gap-2 rounded-md bg-matcha-500 hover:bg-matcha-600 active:bg-matcha-700 px-4 py-2 text-sm font-medium text-milk-100 transition">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Alumni
        </a>
        @endif
    </div>
</div>

{{-- FILTER --}}
<div class="bg-white rounded-lg border border-milk-300 p-5 mb-6">
    <form method="GET" action="{{ route('alumni.index') }}" class="grid grid-cols-1 md:grid-cols-6 gap-3">

        <div class="md:col-span-2">
            <label class="block text-[11px] font-semibold uppercase tracking-[0.12em] text-ink-muted mb-1.5">Cari</label>
            <div class="relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-ink-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="search" value="{{ $search }}"
                       placeholder="Nama, NIM, email, prodi..."
                       class="w-full rounded-md border border-milk-400 bg-white pl-9 pr-4 py-2 text-sm text-ink-primary placeholder:text-ink-muted focus:border-matcha-500 focus:ring-2 focus:ring-matcha-500/15 focus:outline-none transition">
            </div>
        </div>

        <div>
            <label class="block text-[11px] font-semibold uppercase tracking-[0.12em] text-ink-muted mb-1.5">Status Kerja</label>
            <select name="status_kerja" class="w-full rounded-md border border-milk-400 bg-white px-3 py-2 text-sm text-ink-primary focus:border-matcha-500 focus:ring-2 focus:ring-matcha-500/15 focus:outline-none transition">
                <option value="">Semua</option>
                <option value="PNS" @selected($status_kerja==='PNS')>PNS</option>
                <option value="Swasta" @selected($status_kerja==='Swasta')>Swasta</option>
                <option value="Wirausaha" @selected($status_kerja==='Wirausaha')>Wirausaha</option>
                <option value="Belum Bekerja" @selected($status_kerja==='Belum Bekerja')>Belum Bekerja</option>
            </select>
        </div>

        <div>
            <label class="block text-[11px] font-semibold uppercase tracking-[0.12em] text-ink-muted mb-1.5">Tracking</label>
            <select name="status_tracking" class="w-full rounded-md border border-milk-400 bg-white px-3 py-2 text-sm text-ink-primary focus:border-matcha-500 focus:ring-2 focus:ring-matcha-500/15 focus:outline-none transition">
                <option value="">Semua</option>
                <option value="Sudah" @selected($status_tracking==='Sudah')>Sudah Dilacak</option>
                <option value="Belum" @selected($status_tracking==='Belum')>Belum Dilacak</option>
            </select>
        </div>

        <div>
            <label class="block text-[11px] font-semibold uppercase tracking-[0.12em] text-ink-muted mb-1.5">Kelengkapan</label>
            <select name="kelengkapan" class="w-full rounded-md border border-milk-400 bg-white px-3 py-2 text-sm text-ink-primary focus:border-matcha-500 focus:ring-2 focus:ring-matcha-500/15 focus:outline-none transition">
                <option value="">Semua</option>
                <option value="lengkap" @selected(($kelengkapan ?? '')==='lengkap')>Lengkap 8 Poin</option>
                <option value="belum_lengkap" @selected(($kelengkapan ?? '')==='belum_lengkap')>Belum Lengkap</option>
            </select>
        </div>

        <div>
            <label class="block text-[11px] font-semibold uppercase tracking-[0.12em] text-ink-muted mb-1.5">Data Kurang</label>
            <select name="missing_field" class="w-full rounded-md border border-milk-400 bg-white px-3 py-2 text-sm text-ink-primary focus:border-matcha-500 focus:ring-2 focus:ring-matcha-500/15 focus:outline-none transition">
                <option value="">Semua</option>
                @foreach(($tracking_fields ?? []) as $field => $label)
                    <option value="{{ $field }}" @selected(($missing_field ?? '')===$field)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="md:col-span-6 flex gap-2 pt-1">
            <button type="submit" class="inline-flex items-center gap-2 rounded-md bg-ink-primary hover:bg-matcha-700 px-4 py-2 text-sm font-medium text-milk-100 transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                </svg>
                Terapkan Filter
            </button>
            @if($search || $status_kerja || $status_tracking || ($missing_field ?? '') || ($kelengkapan ?? ''))
                <a href="{{ route('alumni.index') }}" class="inline-flex items-center gap-2 rounded-md border border-milk-400 bg-white px-4 py-2 text-sm font-medium text-ink-secondary hover:bg-milk-100 transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

{{-- ERROR --}}
@if(!empty($error ?? null))
    <div class="mb-6 rounded-md bg-red-50 border border-red-200 p-4 text-sm text-red-800">
        {{ $error }}
    </div>
@endif

{{-- TABLE --}}
<div class="bg-white rounded-lg border border-milk-300 overflow-hidden">

    @if($alumni->count() === 0)
        <div class="py-20 text-center">
            <div class="mx-auto h-14 w-14 rounded-full bg-milk-100 flex items-center justify-center mb-4">
                <svg class="h-6 w-6 text-ink-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <p class="text-ink-primary font-semibold">Tidak ada data ditemukan</p>
            <p class="text-ink-muted text-sm mt-1">Coba ubah filter atau kata kunci pencarian</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-milk-50 border-b border-milk-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-[11px] font-semibold uppercase tracking-[0.12em] text-ink-muted">Alumni</th>
                        <th class="px-6 py-3 text-left text-[11px] font-semibold uppercase tracking-[0.12em] text-ink-muted">NIM</th>
                        <th class="px-6 py-3 text-left text-[11px] font-semibold uppercase tracking-[0.12em] text-ink-muted">Prodi</th>
                        <th class="px-6 py-3 text-left text-[11px] font-semibold uppercase tracking-[0.12em] text-ink-muted">Pekerjaan</th>
                        <th class="px-6 py-3 text-left text-[11px] font-semibold uppercase tracking-[0.12em] text-ink-muted">Status</th>
                        <th class="px-6 py-3 text-left text-[11px] font-semibold uppercase tracking-[0.12em] text-ink-muted">Kelengkapan</th>
                        <th class="px-6 py-3 text-left text-[11px] font-semibold uppercase tracking-[0.12em] text-ink-muted">Tracking</th>
                        <th class="px-6 py-3 text-right text-[11px] font-semibold uppercase tracking-[0.12em] text-ink-muted">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-milk-200">
                    @foreach($alumni as $row)
                        @php
                            $tracking = strtolower($row['status_tracking'] ?? '');
                            $tracked = str_contains($tracking, 'sudah');
                            $initial = strtoupper(substr($row['nama'] ?? '?', 0, 1));
                        @endphp
                        <tr class="hover:bg-milk-50 transition">
                            <td class="px-6 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 items-center justify-center rounded-md bg-matcha-500 text-milk-100 text-sm font-semibold flex-shrink-0">
                                        {{ $initial }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-medium text-ink-primary truncate">{{ $row['nama'] ?? '—' }}</div>
                                        <div class="text-xs text-ink-muted truncate font-mono">{{ $row['email'] ?? 'Tanpa email' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-3 font-mono text-xs text-ink-secondary">{{ $row['nim'] ?? '—' }}</td>
                            <td class="px-6 py-3">
                                <div class="text-ink-primary">{{ $row['prodi'] ?? '—' }}</div>
                                <div class="text-xs text-ink-muted">{{ $row['fakultas'] ?? '' }}</div>
                            </td>
                            <td class="px-6 py-3">
                                <div class="text-ink-primary truncate max-w-[180px]">{{ $row['tempat_kerja'] ?? '—' }}</div>
                                <div class="text-xs text-ink-muted truncate max-w-[180px]">{{ $row['posisi'] ?? '' }}</div>
                            </td>
                            <td class="px-6 py-3">
                                @if($row['status_kerja'] ?? null)
                                    <span class="inline-flex items-center rounded-full bg-matcha-50 px-2.5 py-0.5 text-xs font-medium text-matcha-700 ring-1 ring-matcha-200">
                                        {{ $row['status_kerja'] }}
                                    </span>
                                @else
                                    <span class="text-xs text-ink-muted">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-3">
                                @php
                                    $percent = $row['_tracking_percent'] ?? 0;
                                    $missing = $row['_tracking_missing'] ?? [];
                                @endphp
                                <div class="min-w-[130px]">
                                    <div class="flex items-center justify-between text-[11px] mb-1">
                                        <span class="font-mono text-ink-primary">{{ $percent }}%</span>
                                        <span class="text-ink-muted">{{ count($missing) }} kurang</span>
                                    </div>
                                    <div class="h-1.5 w-full rounded-full bg-milk-200 overflow-hidden">
                                        <div class="h-full rounded-full {{ $percent === 100 ? 'bg-matcha-500' : 'bg-amber-500' }}" style="width: {{ min($percent, 100) }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-3">
                                @if($tracked)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-matcha-500 px-2.5 py-0.5 text-xs font-medium text-milk-100">
                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Sudah
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-milk-200 px-2.5 py-0.5 text-xs font-medium text-ink-secondary ring-1 ring-milk-300">
                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        Belum
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-3 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('alumni.show', $row['id']) }}" title="Detail"
                                       class="p-1.5 rounded-md hover:bg-milk-100 text-ink-secondary hover:text-ink-primary transition">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                    @if(auth()->user()->isAdmin())
                                        <a href="{{ route('alumni.edit', $row['id']) }}" title="Edit"
                                           class="p-1.5 rounded-md hover:bg-milk-100 text-ink-secondary hover:text-ink-primary transition">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>
                                        <form method="POST" action="{{ route('alumni.destroy', $row['id']) }}" class="inline"
                                              onsubmit="return confirm('Hapus data {{ addslashes($row['nama'] ?? '') }}? Tindakan ini tidak bisa dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus"
                                                    class="p-1.5 rounded-md hover:bg-red-50 text-ink-secondary hover:text-red-600 transition">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="px-6 py-4 border-t border-milk-200 bg-milk-50">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-sm text-ink-secondary">
                <div>
                    Menampilkan
                    <span class="font-mono text-ink-primary">{{ $alumni->firstItem() ?? 0 }}</span>–<span class="font-mono text-ink-primary">{{ $alumni->lastItem() ?? 0 }}</span>
                    dari
                    <span class="font-mono text-ink-primary">{{ number_format($alumni->total(), 0, ',', '.') }}</span> alumni
                </div>
                <div>
                    {{ $alumni->onEachSide(1)->links() }}
                </div>
            </div>
        </div>
    @endif
</div>

{{-- PRIVACY --}}
<div class="mt-6 rounded-lg bg-milk-100 border border-milk-300 p-4">
    <div class="flex items-start gap-3">
        <svg class="h-4 w-4 text-matcha-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
        </svg>
        <div class="text-xs text-ink-secondary leading-relaxed">
            Semua data yang ditampilkan bersifat <span class="text-ink-primary font-medium">rahasia</span> untuk kepentingan pembelajaran. Akses tercatat pada akun: <span class="font-mono text-ink-primary">{{ auth()->user()->email }}</span>.
        </div>
    </div>
</div>

@endsection
