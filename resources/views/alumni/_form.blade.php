@php
    $d = $data ?? [];
    $val = fn($key, $default = '') => old($key, $d[$key] ?? $default);
@endphp

{{-- ============ SECTION 1: Data Akademik ============ --}}
<div class="bg-white rounded-xl border border-slate-200 p-6">
    <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/></svg>
        </div>
        <div>
            <h3 class="font-semibold text-slate-900">Data Akademik</h3>
            <p class="text-xs text-slate-500">Informasi perkuliahan alumni</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1.5">
                Nama Lengkap <span class="text-red-500">*</span>
            </label>
            <input type="text" name="nama" value="{{ $val('nama') }}" required
                   class="w-full rounded-lg border-slate-300 border px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition"
                   placeholder="John Doe">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">NIM</label>
            <input type="text" name="nim" value="{{ $val('nim') }}"
                   class="w-full rounded-lg border-slate-300 border px-4 py-2.5 text-sm font-mono focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition"
                   placeholder="1234567890">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Tahun Masuk</label>
            <input type="number" name="tahun_masuk" value="{{ $val('tahun_masuk') }}" min="1950" max="{{ date('Y')+1 }}"
                   class="w-full rounded-lg border-slate-300 border px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition"
                   placeholder="2018">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Lulus</label>
            <input type="text" name="tanggal_lulus" value="{{ $val('tanggal_lulus') }}"
                   class="w-full rounded-lg border-slate-300 border px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition"
                   placeholder="2022-08-15">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Fakultas</label>
            <input type="text" name="fakultas" value="{{ $val('fakultas') }}"
                   class="w-full rounded-lg border-slate-300 border px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition"
                   placeholder="Fakultas Teknik">
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Program Studi</label>
            <input type="text" name="prodi" value="{{ $val('prodi') }}"
                   class="w-full rounded-lg border-slate-300 border px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition"
                   placeholder="Teknik Informatika">
        </div>
    </div>
</div>

{{-- ============ SECTION 2: Kontak (poin #2, #3) ============ --}}
<div class="bg-white rounded-xl border border-slate-200 p-6">
    <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
        </div>
        <div>
            <h3 class="font-semibold text-slate-900">Kontak</h3>
            <p class="text-xs text-slate-500">Poin #2 (Email) & #3 (No HP) instruksi tugas</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Email</label>
            <input type="email" name="email" value="{{ $val('email') }}"
                   class="w-full rounded-lg border-slate-300 border px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition"
                   placeholder="alumni@example.com">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">No HP</label>
            <input type="text" name="no_hp" value="{{ $val('no_hp') }}"
                   class="w-full rounded-lg border-slate-300 border px-4 py-2.5 text-sm font-mono focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition"
                   placeholder="+628123456789">
        </div>
    </div>
</div>

{{-- ============ SECTION 3: Sosmed Pribadi (poin #1) ============ --}}
<div class="bg-white rounded-xl border border-slate-200 p-6">
    <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-pink-50 text-pink-600">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
        </div>
        <div>
            <h3 class="font-semibold text-slate-900">Media Sosial Pribadi</h3>
            <p class="text-xs text-slate-500">Poin #1 instruksi tugas — LinkedIn, IG, FB, TikTok</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">LinkedIn</label>
            <input type="text" name="linkedin" value="{{ $val('linkedin') }}"
                   class="w-full rounded-lg border-slate-300 border px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition"
                   placeholder="https://linkedin.com/in/username">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Instagram</label>
            <input type="text" name="instagram" value="{{ $val('instagram') }}"
                   class="w-full rounded-lg border-slate-300 border px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition"
                   placeholder="@username atau URL">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Facebook</label>
            <input type="text" name="facebook" value="{{ $val('facebook') }}"
                   class="w-full rounded-lg border-slate-300 border px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition"
                   placeholder="https://facebook.com/username">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">TikTok</label>
            <input type="text" name="tiktok" value="{{ $val('tiktok') }}"
                   class="w-full rounded-lg border-slate-300 border px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition"
                   placeholder="@username atau URL">
        </div>
    </div>
</div>

{{-- ============ SECTION 4: Pekerjaan (poin #4-8) ============ --}}
<div class="bg-white rounded-xl border border-slate-200 p-6">
    <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.9 23.9 0 0112 15a23.9 23.9 0 01-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        </div>
        <div>
            <h3 class="font-semibold text-slate-900">Informasi Pekerjaan</h3>
            <p class="text-xs text-slate-500">Poin #4–#8 instruksi tugas</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Tempat Kerja</label>
            <input type="text" name="tempat_kerja" value="{{ $val('tempat_kerja') }}"
                   class="w-full rounded-lg border-slate-300 border px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition"
                   placeholder="PT. Contoh Teknologi">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Posisi / Jabatan</label>
            <input type="text" name="posisi" value="{{ $val('posisi') }}"
                   class="w-full rounded-lg border-slate-300 border px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition"
                   placeholder="Software Engineer">
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Alamat Kerja</label>
            <textarea name="alamat_kerja" rows="2"
                      class="w-full rounded-lg border-slate-300 border px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition"
                      placeholder="Alamat lengkap tempat kerja">{{ $val('alamat_kerja') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Status Kerja</label>
            <select name="status_kerja"
                    class="w-full rounded-lg border-slate-300 border px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition">
                @php
                    $skRaw = strtolower((string) $val('status_kerja'));
                    $sk = str_contains($skRaw, 'pns') ? 'PNS' : (str_contains($skRaw, 'wirausaha') ? 'Wirausaha' : (str_contains($skRaw, 'belum') ? 'Belum Bekerja' : (str_contains($skRaw, 'swasta') ? 'Swasta' : '')));
                @endphp
                <option value="">— Pilih —</option>
                <option value="PNS"           @selected($sk==='PNS')>PNS</option>
                <option value="Swasta"        @selected($sk==='Swasta')>Swasta</option>
                <option value="Wirausaha"     @selected($sk==='Wirausaha')>Wirausaha</option>
                <option value="Belum Bekerja" @selected($sk==='Belum Bekerja')>Belum Bekerja</option>
            </select>
            <p class="mt-1 text-xs text-slate-500">Poin #7 instruksi tugas</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Sosmed Perusahaan</label>
            <input type="text" name="sosmed_perusahaan" value="{{ $val('sosmed_perusahaan') }}"
                   class="w-full rounded-lg border-slate-300 border px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition"
                   placeholder="https://linkedin.com/company/...">
            <p class="mt-1 text-xs text-slate-500">Poin #8 instruksi tugas</p>
        </div>
    </div>
</div>

{{-- ============ SECTION 5: Status Tracking ============ --}}
<div class="bg-white rounded-xl border border-slate-200 p-6">
    <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
        </div>
        <div>
            <h3 class="font-semibold text-slate-900">Status Tracking</h3>
            <p class="text-xs text-slate-500">Tandai "Sudah" bila semua data (sosmed, email, HP, pekerjaan) sudah terlacak lengkap</p>
        </div>
    </div>

    @php
        $stRaw = strtolower((string) $val('status_tracking', 'Belum'));
        $st = str_contains($stRaw, 'sudah') ? 'Sudah' : 'Belum';
    @endphp
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <label class="relative flex items-center gap-3 rounded-xl border-2 p-4 cursor-pointer transition
                      {{ $st==='Belum' ? 'border-amber-500 bg-amber-50' : 'border-slate-200 hover:border-slate-300' }}">
            <input type="radio" name="status_tracking" value="Belum" @checked($st==='Belum') class="sr-only">
            <div class="flex h-10 w-10 items-center justify-center rounded-lg {{ $st==='Belum' ? 'bg-amber-500 text-white' : 'bg-slate-100 text-slate-400' }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="font-semibold text-slate-900">Belum Dilacak</p>
                <p class="text-xs text-slate-500">Data tracking belum lengkap</p>
            </div>
        </label>

        <label class="relative flex items-center gap-3 rounded-xl border-2 p-4 cursor-pointer transition
                      {{ $st==='Sudah' ? 'border-emerald-500 bg-emerald-50' : 'border-slate-200 hover:border-slate-300' }}">
            <input type="radio" name="status_tracking" value="Sudah" @checked($st==='Sudah') class="sr-only">
            <div class="flex h-10 w-10 items-center justify-center rounded-lg {{ $st==='Sudah' ? 'bg-emerald-500 text-white' : 'bg-slate-100 text-slate-400' }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </div>
            <div>
                <p class="font-semibold text-slate-900">Sudah Dilacak</p>
                <p class="text-xs text-slate-500">Semua data sudah lengkap</p>
            </div>
        </label>
    </div>
</div>

{{-- ============ PRIVACY REMINDER ============ --}}
<div class="rounded-xl bg-amber-50 border border-amber-200 p-4">
    <div class="flex items-start gap-3">
        <svg class="h-5 w-5 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
        </svg>
        <div class="text-sm text-amber-800">
            Data yang kamu input bersifat <strong>rahasia</strong> dan hanya untuk kepentingan pembelajaran. Dilarang menyebarluaskan.
        </div>
    </div>
</div>
