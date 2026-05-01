@extends('layouts.app')

@section('title', 'Statistik')
@section('heading', 'Statistik & Analytics')

@push('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@endpush

@section('content')

{{-- ================= HEADER ================= --}}
<div class="mb-8">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700 mb-3">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Analytics
            </div>
            <h2 class="text-2xl font-extrabold text-slate-900">Statistik Alumni</h2>
            <p class="text-slate-500 mt-1">Visualisasi lengkap data tracking {{ number_format($stats['total'] ?? 0, 0, ',', '.') }} alumni</p>
        </div>
    </div>
</div>

{{-- ================= KPI CARDS ================= --}}
@php
    $total = $stats['total'] ?? 0;
    $tracked = $stats['tracked'] ?? 0;
    $belumTracked = $stats['belum_tracked'] ?? 0;
    $complete = $stats['complete'] ?? 0;
    $incomplete = $stats['incomplete'] ?? 0;
    $trackedPct = $total > 0 ? round(($tracked / $total) * 100, 1) : 0;
    $completePct = $total > 0 ? round(($complete / $total) * 100, 1) : 0;
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="bg-gradient-to-br from-indigo-500 to-violet-600 rounded-xl p-5 text-white shadow-lg shadow-indigo-500/20">
        <p class="text-xs font-medium uppercase tracking-wider text-indigo-100">Total Alumni</p>
        <p class="text-3xl font-extrabold mt-2">{{ number_format($total, 0, ',', '.') }}</p>
        <p class="text-xs text-indigo-100 mt-1">Tersimpan di Supabase</p>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-xs font-medium uppercase tracking-wider text-slate-500">Lengkap 8 Poin</p>
        <p class="text-3xl font-extrabold text-emerald-600 mt-2">{{ number_format($complete, 0, ',', '.') }}</p>
        <p class="text-xs text-slate-400 mt-1">{{ $completePct }}% dari total</p>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-xs font-medium uppercase tracking-wider text-slate-500">Belum Lengkap</p>
        <p class="text-3xl font-extrabold text-amber-600 mt-2">{{ number_format($incomplete, 0, ',', '.') }}</p>
        <p class="text-xs text-slate-400 mt-1">{{ max(100 - $completePct, 0) }}% sisa</p>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-xs font-medium uppercase tracking-wider text-slate-500">Bekerja</p>
        <p class="text-3xl font-extrabold text-slate-900 mt-2">
            {{ number_format(($stats['pns'] ?? 0) + ($stats['swasta'] ?? 0) + ($stats['wirausaha'] ?? 0), 0, ',', '.') }}
        </p>
        <p class="text-xs text-slate-400 mt-1">PNS + Swasta + Wirausaha</p>
    </div>
</div>

{{-- ================= CHARTS ROW 1 ================= --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

    {{-- Donut Chart: Status Kerja --}}
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <div class="flex items-start justify-between mb-5">
            <div>
                <h3 class="text-base font-semibold text-slate-900">Distribusi Status Kerja</h3>
                <p class="text-sm text-slate-500 mt-0.5">PNS, Swasta, Wirausaha & Belum Isi</p>
            </div>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 px-2.5 py-1 text-[11px] font-medium text-indigo-700">
                7
            </span>
        </div>
        <div class="relative h-72">
            <canvas id="chartStatusKerja"></canvas>
        </div>
    </div>

    {{-- Bar Chart: Tracking Progress --}}
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <div class="flex items-start justify-between mb-5">
            <div>
                <h3 class="text-base font-semibold text-slate-900">Progres Tracking</h3>
                <p class="text-sm text-slate-500 mt-0.5">Status pelacakan data alumni</p>
            </div>
        </div>
        <div class="relative h-72">
            <canvas id="chartTracking"></canvas>
        </div>
    </div>
</div>

{{-- ================= CHART ROW 2: Data Tracking Tersedia ================= --}}
<div class="bg-white rounded-xl border border-slate-200 p-6 mb-6">
    <div class="flex items-start justify-between mb-5">
        <div>
            <h3 class="text-base font-semibold text-slate-900">Ketersediaan Data Tracking</h3>
            <p class="text-sm text-slate-500 mt-0.5">Berapa banyak alumni yang datanya sudah terisi per kategori</p>
        </div>
        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-medium text-emerald-700">
            1-8
        </span>
    </div>
    <div class="relative h-80">
        <canvas id="chartKontak"></canvas>
    </div>
</div>

{{-- ================= RAW TABLE ================= --}}
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="p-6 border-b border-slate-200">
        <h3 class="text-base font-semibold text-slate-900">Data Lengkap (Tabel)</h3>
        <p class="text-sm text-slate-500 mt-0.5">Breakdown semua angka untuk referensi</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-3 text-left font-semibold text-slate-700">Kategori</th>
                    <th class="px-6 py-3 text-left font-semibold text-slate-700">Indikator</th>
                    <th class="px-6 py-3 text-right font-semibold text-slate-700">Jumlah</th>
                    <th class="px-6 py-3 text-right font-semibold text-slate-700">Persen</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @php
                    $rows = [
                        ['Status Kerja', 'PNS', $stats['pns'] ?? 0, 'emerald'],
                        ['Status Kerja', 'Swasta', $stats['swasta'] ?? 0, 'blue'],
                        ['Status Kerja', 'Wirausaha', $stats['wirausaha'] ?? 0, 'amber'],
                        ['Status Kerja', 'Belum Terisi', $stats['belum_kerja'] ?? 0, 'slate'],
                        ['Tracking', 'Sudah Dilacak', $stats['tracked'] ?? 0, 'emerald'],
                        ['Tracking', 'Belum Dilacak', $stats['belum_tracked'] ?? 0, 'amber'],
                        ['Tracking', 'Lengkap 8 Poin', $stats['complete'] ?? 0, 'emerald'],
                        ['Tracking', 'Belum Lengkap', $stats['incomplete'] ?? 0, 'amber'],
                        ['Kontak', 'Punya Email', $stats['ada_email'] ?? 0, 'indigo'],
                        ['Kontak', 'Punya No HP', $stats['ada_nohp'] ?? 0, 'indigo'],
                        ['Sosmed', 'Punya LinkedIn', $stats['ada_linkedin'] ?? 0, 'blue'],
                        ['Sosmed', 'Punya Instagram', $stats['ada_instagram'] ?? 0, 'pink'],
                        ['Sosmed', 'Punya Facebook', $stats['ada_facebook'] ?? 0, 'blue'],
                        ['Sosmed', 'Punya TikTok', $stats['ada_tiktok'] ?? 0, 'slate'],
                        ['Pekerjaan', 'Punya Tempat Kerja', $stats['ada_tempat_kerja'] ?? 0, 'emerald'],
                        ['Pekerjaan', 'Punya Alamat Kerja', $stats['ada_alamat_kerja'] ?? 0, 'emerald'],
                        ['Pekerjaan', 'Punya Posisi', $stats['ada_posisi'] ?? 0, 'emerald'],
                        ['Pekerjaan', 'Punya Sosmed Perusahaan', $stats['ada_sosmed_perusahaan'] ?? 0, 'emerald'],
                    ];
                @endphp
                @foreach($rows as $r)
                    @php $pct = $total > 0 ? round(($r[2] / $total) * 100, 1) : 0; @endphp
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-3 text-slate-500 text-xs uppercase tracking-wider font-medium">{{ $r[0] }}</td>
                        <td class="px-6 py-3 font-medium text-slate-900">{{ $r[1] }}</td>
                        <td class="px-6 py-3 text-right font-semibold text-slate-900">{{ number_format($r[2], 0, ',', '.') }}</td>
                        <td class="px-6 py-3 text-right">
                            <span class="inline-flex items-center rounded-full bg-{{ $r[3] }}-50 px-2 py-0.5 text-xs font-medium text-{{ $r[3] }}-700">{{ $pct }}%</span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const totalAlumni = {{ (int)($stats['total'] ?? 0) }};

    // ========== CHART 1: Status Kerja (Donut) ==========
    new Chart(document.getElementById('chartStatusKerja'), {
        type: 'doughnut',
        data: {
            labels: ['PNS', 'Swasta', 'Wirausaha', 'Belum Isi'],
            datasets: [{
                data: [
                    {{ (int)($stats['pns'] ?? 0) }},
                    {{ (int)($stats['swasta'] ?? 0) }},
                    {{ (int)($stats['wirausaha'] ?? 0) }},
                    {{ (int)($stats['belum_kerja'] ?? 0) }}
                ],
                backgroundColor: ['#10b981', '#3b82f6', '#f59e0b', '#cbd5e1'],
                borderWidth: 0,
                hoverOffset: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { padding: 16, usePointStyle: true, pointStyle: 'circle', font: { size: 12, weight: 500 } }
                },
                tooltip: {
                    callbacks: {
                        label: function(ctx) {
                            const val = ctx.parsed;
                            const pct = totalAlumni > 0 ? ((val / totalAlumni) * 100).toFixed(1) : 0;
                            return ` ${ctx.label}: ${val.toLocaleString('id-ID')} (${pct}%)`;
                        }
                    }
                }
            }
        }
    });

    // ========== CHART 2: Tracking (Bar) ==========
    new Chart(document.getElementById('chartTracking'), {
        type: 'bar',
        data: {
            labels: ['Sudah Dilacak', 'Belum Dilacak'],
            datasets: [{
                data: [
                    {{ (int)($stats['tracked'] ?? 0) }},
                    {{ (int)($stats['belum_tracked'] ?? 0) }}
                ],
                backgroundColor: ['#10b981', '#f59e0b'],
                borderRadius: 8,
                borderSkipped: false,
                barThickness: 60
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(ctx) {
                            const pct = totalAlumni > 0 ? ((ctx.parsed.y / totalAlumni) * 100).toFixed(1) : 0;
                            return ` ${ctx.parsed.y.toLocaleString('id-ID')} (${pct}%)`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f1f5f9' },
                    ticks: { callback: v => v.toLocaleString('id-ID') }
                },
                x: { grid: { display: false } }
            }
        }
    });

    // ========== CHART 3: Tracking fields (Horizontal Bar) ==========
    new Chart(document.getElementById('chartKontak'), {
        type: 'bar',
        data: {
            labels: ['Email', 'No HP', 'LinkedIn', 'Instagram', 'Facebook', 'TikTok', 'Tempat Kerja', 'Alamat Kerja', 'Posisi', 'Sosmed Perusahaan'],
            datasets: [{
                label: 'Alumni dengan data terisi',
                data: [
                    {{ (int)($stats['ada_email'] ?? 0) }},
                    {{ (int)($stats['ada_nohp'] ?? 0) }},
                    {{ (int)($stats['ada_linkedin'] ?? 0) }},
                    {{ (int)($stats['ada_instagram'] ?? 0) }},
                    {{ (int)($stats['ada_facebook'] ?? 0) }},
                    {{ (int)($stats['ada_tiktok'] ?? 0) }},
                    {{ (int)($stats['ada_tempat_kerja'] ?? 0) }},
                    {{ (int)($stats['ada_alamat_kerja'] ?? 0) }},
                    {{ (int)($stats['ada_posisi'] ?? 0) }},
                    {{ (int)($stats['ada_sosmed_perusahaan'] ?? 0) }}
                ],
                backgroundColor: ['#6366f1', '#8b5cf6', '#0ea5e9', '#ec4899', '#3b82f6', '#64748b', '#10b981', '#14b8a6', '#22c55e', '#0f766e'],
                borderRadius: 6,
                borderSkipped: false
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(ctx) {
                            const pct = totalAlumni > 0 ? ((ctx.parsed.x / totalAlumni) * 100).toFixed(1) : 0;
                            return ` ${ctx.parsed.x.toLocaleString('id-ID')} alumni (${pct}% dari total)`;
                        }
                    }
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    grid: { color: '#f1f5f9' },
                    ticks: { callback: v => v.toLocaleString('id-ID') }
                },
                y: { grid: { display: false } }
            }
        }
    });
</script>
@endpush
