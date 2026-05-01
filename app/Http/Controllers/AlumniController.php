<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Pagination\LengthAwarePaginator;

class AlumniController extends Controller
{
    private string $baseUrl;
    private string $apiKey;
    private string $table;
    private int $perPage = 15;

    /**
     * Whitelist kolom sesuai schema Supabase (screenshot yang kamu kirim)
     */
    private array $fillable = [
        'nama', 'nim', 'tahun_masuk', 'tanggal_lulus',
        'fakultas', 'prodi', 'email', 'no_hp',
        'linkedin', 'instagram', 'facebook', 'tiktok',
        'tempat_kerja', 'alamat_kerja', 'posisi',
        'status_kerja', 'sosmed_perusahaan', 'status_tracking',
    ];

    private array $trackingFields = [
        'email'             => 'Email',
        'no_hp'             => 'No HP',
        'linkedin'          => 'LinkedIn',
        'instagram'         => 'Instagram',
        'facebook'          => 'Facebook',
        'tiktok'            => 'TikTok',
        'tempat_kerja'      => 'Tempat Kerja',
        'alamat_kerja'      => 'Alamat Kerja',
        'posisi'            => 'Posisi',
        'status_kerja'      => 'Status Kerja',
        'sosmed_perusahaan' => 'Sosmed Perusahaan',
    ];

    private array $exportColumns = [
        'nama'              => 'Nama',
        'nim'               => 'NIM',
        'tahun_masuk'       => 'Tahun Masuk',
        'tanggal_lulus'     => 'Tanggal Lulus',
        'fakultas'          => 'Fakultas',
        'prodi'             => 'Program Studi',
        'email'             => 'Email',
        'no_hp'             => 'No HP',
        'linkedin'          => 'LinkedIn',
        'instagram'         => 'Instagram',
        'facebook'          => 'Facebook',
        'tiktok'            => 'TikTok',
        'tempat_kerja'      => 'Tempat Kerja',
        'alamat_kerja'      => 'Alamat Kerja',
        'posisi'            => 'Posisi',
        'status_kerja'      => 'Status Kerja',
        'sosmed_perusahaan' => 'Sosmed Perusahaan',
        'status_tracking'   => 'Status Tracking',
    ];

    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.supabase.url'), '/') . '/rest/v1';
        $this->apiKey  = (string) config('services.supabase.key');
        $this->table   = (string) config('services.supabase.table', 'alumni');
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    private function headers(array $extra = []): array
    {
        return array_merge([
            'apikey'        => $this->apiKey,
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Accept'        => 'application/json',
            'Content-Type'  => 'application/json',
        ], $extra);
    }

    /**
     * Hitung total row dengan PostgREST count=exact (HEAD request → super cepat).
     * Ambil total dari header Content-Range: "0-9/140000".
     */
    private function countRows(array $filters = []): int
    {
        $response = Http::withHeaders($this->headers([
            'Prefer' => 'count=exact',
            'Range'  => '0-0',
        ]))->get($this->baseUrl . '/' . $this->table, array_merge([
            'select' => 'id',
        ], $filters));

        if ($response->failed()) {
            Log::error('Supabase count failed', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);
            return 0;
        }

        $range = $response->header('Content-Range');
        if (preg_match('/\/(\d+)$/', (string) $range, $m)) {
            return (int) $m[1];
        }
        return 0;
    }

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD — total + breakdown status_kerja + status_tracking
    |--------------------------------------------------------------------------
    */

    public function dashboard()
    {
        $stats = Cache::remember('alumni.dashboard', 60, function () {
            return [
                'total'      => $this->countRows(),
                'pns'        => $this->countRows(['status_kerja' => 'ilike.*pns*']),
                'swasta'     => $this->countRows(['status_kerja' => 'ilike.*swasta*']),
                'wirausaha'  => $this->countRows(['status_kerja' => 'ilike.*wirausaha*']),
                'tracked'    => $this->countRows(['status_tracking' => 'ilike.*sudah*']),
                'complete'   => $this->countRows($this->completeTrackingFilters()),
            ];
        });

        $stats['belum_kerja']   = max($stats['total'] - ($stats['pns'] + $stats['swasta'] + $stats['wirausaha']), 0);
        $stats['belum_tracked'] = max($stats['total'] - $stats['tracked'], 0);
        $stats['incomplete']    = max($stats['total'] - $stats['complete'], 0);

        return view('dashboard', ['stats' => $stats]);
    }

    /*
    |--------------------------------------------------------------------------
    | STATISTIK — data lengkap untuk chart
    |--------------------------------------------------------------------------
    */

    public function statistik()
    {
        $stats = Cache::remember('alumni.statistik', 60, function () {
            return [
                'total'         => $this->countRows(),
                'pns'           => $this->countRows(['status_kerja' => 'ilike.*pns*']),
                'swasta'        => $this->countRows(['status_kerja' => 'ilike.*swasta*']),
                'wirausaha'     => $this->countRows(['status_kerja' => 'ilike.*wirausaha*']),
                'tracked'       => $this->countRows(['status_tracking' => 'ilike.*sudah*']),
                'complete'      => $this->countRows($this->completeTrackingFilters()),
                'ada_linkedin'  => $this->countRows(['linkedin'  => 'not.is.null']),
                'ada_instagram' => $this->countRows(['instagram' => 'not.is.null']),
                'ada_facebook'  => $this->countRows(['facebook'  => 'not.is.null']),
                'ada_tiktok'    => $this->countRows(['tiktok'    => 'not.is.null']),
                'ada_email'     => $this->countRows(['email'     => 'not.is.null']),
                'ada_nohp'      => $this->countRows(['no_hp'     => 'not.is.null']),
                'ada_tempat_kerja'      => $this->countRows(['tempat_kerja' => 'not.is.null']),
                'ada_alamat_kerja'      => $this->countRows(['alamat_kerja' => 'not.is.null']),
                'ada_posisi'            => $this->countRows(['posisi' => 'not.is.null']),
                'ada_sosmed_perusahaan' => $this->countRows(['sosmed_perusahaan' => 'not.is.null']),
            ];
        });

        $stats['belum_kerja']   = max($stats['total'] - ($stats['pns'] + $stats['swasta'] + $stats['wirausaha']), 0);
        $stats['belum_tracked'] = max($stats['total'] - $stats['tracked'], 0);
        $stats['incomplete']    = max($stats['total'] - $stats['complete'], 0);

        return view('statistik', ['stats' => $stats]);
    }

    /*
    |--------------------------------------------------------------------------
    | INDEX — list alumni dengan search + filter + pagination
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $search       = trim((string) $request->get('search', ''));
        $statusKerja  = trim((string) $request->get('status_kerja', ''));
        $tracking     = trim((string) $request->get('status_tracking', ''));
        $missingField = trim((string) $request->get('missing_field', ''));
        $kelengkapan  = trim((string) $request->get('kelengkapan', ''));
        $page         = max((int) $request->get('page', 1), 1);
        $offset       = ($page - 1) * $this->perPage;

        $query = array_merge([
            'select' => '*',
            'order'  => 'id.desc',
            'limit'  => $this->perPage,
            'offset' => $offset,
        ], $this->buildListFilters($request));

        $response = Http::withHeaders($this->headers([
            'Prefer' => 'count=exact',
        ]))->get($this->baseUrl . '/' . $this->table, $query);

        if ($response->failed()) {
            Log::error('Supabase index failed', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);
            return view('alumni.index', [
                'alumni'          => new LengthAwarePaginator([], 0, $this->perPage, $page, ['path' => url('/alumni')]),
                'search'          => $search,
                'status_kerja'    => $statusKerja,
                'status_tracking' => $tracking,
                'missing_field'   => $missingField,
                'kelengkapan'     => $kelengkapan,
                'tracking_fields' => $this->trackingFields,
                'error'           => 'Gagal memuat data dari Supabase. Cek koneksi & API key.',
            ]);
        }

        $rows  = array_map(fn ($row) => $this->withTrackingMeta($row), $response->json() ?? []);
        $total = 0;
        if (preg_match('/\/(\d+)$/', (string) $response->header('Content-Range'), $m)) {
            $total = (int) $m[1];
        }

        $alumni = new LengthAwarePaginator(
            $rows, $total, $this->perPage, $page,
            [
                'path'  => url('/alumni'),
                'query' => $request->query(),
            ]
        );

        return view('alumni.index', [
            'alumni'          => $alumni,
            'search'          => $search,
            'status_kerja'    => $statusKerja,
            'status_tracking' => $tracking,
            'missing_field'   => $missingField,
            'kelengkapan'     => $kelengkapan,
            'tracking_fields' => $this->trackingFields,
        ]);
    }

    public function api(Request $request)
    {
        $limit = min(max((int) $request->get('limit', 25), 1), 100);

        $query = array_merge([
            'select' => '*',
            'order'  => 'id.desc',
            'limit'  => $limit,
            'offset' => max((int) $request->get('offset', 0), 0),
        ], $this->buildListFilters($request));

        $response = Http::withHeaders($this->headers([
            'Prefer' => 'count=exact',
        ]))->get($this->baseUrl . '/' . $this->table, $query);

        if ($response->failed()) {
            return response()->json([
                'message' => 'Gagal memuat data dari Supabase.',
                'detail'  => $this->extractError($response->body()),
            ], 502);
        }

        $total = 0;
        if (preg_match('/\/(\d+)$/', (string) $response->header('Content-Range'), $m)) {
            $total = (int) $m[1];
        }

        return response()->json([
            'total' => $total,
            'data'  => array_map(fn ($row) => $this->withTrackingMeta($row), $response->json() ?? []),
        ]);
    }

    public function export(Request $request)
    {
        $filters = $this->buildListFilters($request);
        $columns = $this->exportColumns + [
            '_tracking_percent' => 'Kelengkapan (%)',
            '_tracking_missing' => 'Data Kurang',
        ];

        $filename = 'tracking-alumni-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($filters, $columns) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, array_values($columns));

            $limit = 1000;
            $offset = 0;

            do {
                $response = Http::withHeaders($this->headers())->get($this->baseUrl . '/' . $this->table, array_merge([
                    'select' => implode(',', array_keys($this->exportColumns)),
                    'order'  => 'id.asc',
                    'limit'  => $limit,
                    'offset' => $offset,
                ], $filters));

                if ($response->failed()) {
                    Log::error('Supabase export failed', [
                        'status' => $response->status(),
                        'body'   => $response->body(),
                    ]);
                    break;
                }

                $rows = $response->json() ?? [];

                foreach ($rows as $row) {
                    $row = $this->withTrackingMeta($row);

                    fputcsv($out, array_map(function ($field) use ($row) {
                        $value = $row[$field] ?? '';

                        if ($field === '_tracking_missing' && is_array($value)) {
                            return implode(', ', array_values($value));
                        }

                        return is_scalar($value) ? (string) $value : '';
                    }, array_keys($columns)));
                }

                $offset += $limit;
                flush();
            } while (count($rows) === $limit);

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $response = Http::withHeaders($this->headers())
            ->get($this->baseUrl . '/' . $this->table, [
                'select' => '*',
                'id'     => 'eq.' . $id,
                'limit'  => 1,
            ]);

        if ($response->failed()) {
            Log::error('Supabase show failed', ['body' => $response->body()]);
            abort(500, 'Gagal memuat data alumni.');
        }

        $data = $response->json();
        if (!is_array($data) || count($data) === 0) {
            abort(404, 'Data alumni tidak ditemukan.');
        }

        return view('alumni.show', ['data' => $this->withTrackingMeta($data[0])]);
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('alumni.create');
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $this->validatePayload($request);
        $payload   = $this->normalizePayload($this->onlyFillable($validated));

        $response = Http::withHeaders($this->headers([
            'Prefer' => 'return=representation',
        ]))->post($this->baseUrl . '/' . $this->table, $payload);

        if ($response->failed()) {
            Log::error('Supabase store failed', [
                'status' => $response->status(),
                'body'   => $response->body(),
                'payload'=> $payload,
            ]);
            return back()
                ->withInput()
                ->with('error', 'Gagal menambah data. ' . $this->extractError($response->body()));
        }

        Cache::forget('alumni.dashboard');
        Cache::forget('alumni.statistik');

        return redirect()->route('alumni.index')
            ->with('success', 'Data alumni berhasil ditambahkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $response = Http::withHeaders($this->headers())
            ->get($this->baseUrl . '/' . $this->table, [
                'select' => '*',
                'id'     => 'eq.' . $id,
                'limit'  => 1,
            ]);

        if ($response->failed()) {
            Log::error('Supabase edit fetch failed', ['body' => $response->body()]);
            abort(500, 'Gagal memuat data.');
        }

        $data = $response->json();
        if (!is_array($data) || count($data) === 0) {
            abort(404, 'Data alumni tidak ditemukan.');
        }

        return view('alumni.edit', ['data' => $data[0]]);
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $validated = $this->validatePayload($request, true);
        $payload   = $this->normalizePayload($this->onlyFillable($validated));

        $response = Http::withHeaders($this->headers([
            'Prefer' => 'return=representation',
        ]))->patch($this->baseUrl . '/' . $this->table . '?id=eq.' . $id, $payload);

        if ($response->failed()) {
            Log::error('Supabase update failed', [
                'body'    => $response->body(),
                'payload' => $payload,
            ]);
            return back()
                ->withInput()
                ->with('error', 'Gagal update data. ' . $this->extractError($response->body()));
        }

        Cache::forget('alumni.dashboard');
        Cache::forget('alumni.statistik');

        return redirect()->route('alumni.show', $id)
            ->with('success', 'Data alumni berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | DESTROY
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $response = Http::withHeaders($this->headers())
            ->delete($this->baseUrl . '/' . $this->table . '?id=eq.' . $id);

        if ($response->failed()) {
            Log::error('Supabase delete failed', ['body' => $response->body()]);
            return back()->with('error', 'Gagal menghapus data.');
        }

        Cache::forget('alumni.dashboard');
        Cache::forget('alumni.statistik');

        return redirect()->route('alumni.index')
            ->with('success', 'Data alumni berhasil dihapus.');
    }

    private function buildListFilters(Request $request): array
    {
        $search       = trim((string) $request->get('search', ''));
        $statusKerja  = $this->normalizeStatusKerja($request->get('status_kerja'));
        $tracking     = $this->normalizeTrackingStatus($request->get('status_tracking'));
        $missingField = trim((string) $request->get('missing_field', ''));
        $kelengkapan  = trim((string) $request->get('kelengkapan', ''));

        $filters = [];

        if ($search !== '') {
            $s = $this->escapeFilter($search);
            $filters['or'] = "(nama.ilike.*{$s}*,nim.ilike.*{$s}*,email.ilike.*{$s}*,prodi.ilike.*{$s}*,tempat_kerja.ilike.*{$s}*,posisi.ilike.*{$s}*)";
        }

        if ($statusKerja !== null) {
            $filters['status_kerja'] = 'ilike.*' . $statusKerja . '*';
        }

        if ($tracking !== null) {
            $filters['status_tracking'] = 'ilike.*' . $tracking . '*';
        }

        if ($kelengkapan === 'belum_lengkap' && $tracking === null) {
            $filters['status_tracking'] = 'ilike.*Belum*';
        }

        if ($missingField !== '' && array_key_exists($missingField, $this->trackingFields)) {
            $filters[$missingField] = 'is.null';
        }

        if ($kelengkapan === 'lengkap') {
            $filters = array_merge($filters, $this->completeTrackingFilters());
        }

        return $filters;
    }

    private function completeTrackingFilters(): array
    {
        $filters = [];

        foreach (array_keys($this->trackingFields) as $field) {
            $filters[$field] = 'not.is.null';
        }

        return $filters;
    }

    private function withTrackingMeta(array $row): array
    {
        $missing = [];

        foreach ($this->trackingFields as $field => $label) {
            if (! $this->hasValue($row[$field] ?? null)) {
                $missing[$field] = $label;
            }
        }

        $totalFields = count($this->trackingFields);
        $filled = $totalFields - count($missing);

        $row['_tracking_missing'] = $missing;
        $row['_tracking_complete'] = count($missing) === 0;
        $row['_tracking_percent'] = $totalFields > 0 ? (int) round(($filled / $totalFields) * 100) : 0;

        return $row;
    }

    private function normalizePayload(array $payload): array
    {
        foreach ($payload as $field => $value) {
            if (is_string($value)) {
                $value = trim($value);
            }

            $payload[$field] = $value === '' ? null : $value;
        }

        foreach (['linkedin', 'instagram', 'facebook', 'tiktok', 'sosmed_perusahaan'] as $field) {
            if (array_key_exists($field, $payload)) {
                $payload[$field] = $this->normalizeSocialValue($payload[$field] ?? null, $field);
            }
        }

        if (array_key_exists('status_kerja', $payload)) {
            $payload['status_kerja'] = $this->normalizeStatusKerja($payload['status_kerja']);
        }

        if (array_key_exists('status_tracking', $payload)) {
            $payload['status_tracking'] = $this->normalizeTrackingStatus($payload['status_tracking']) ?? 'Belum';
        }

        $payload['status_tracking'] = $this->isTrackingComplete($payload) ? 'Sudah' : 'Belum';

        return $payload;
    }

    private function normalizeSocialValue(?string $value, string $field): ?string
    {
        if (! $this->hasValue($value)) {
            return null;
        }

        $value = trim((string) $value);

        if (filter_var($value, FILTER_VALIDATE_URL)) {
            return $value;
        }

        if (str_starts_with($value, 'www.')) {
            return 'https://' . $value;
        }

        $handle = trim(ltrim($value, '@'), "/ \t\n\r\0\x0B");

        if ($field === 'instagram') {
            return 'https://www.instagram.com/' . $handle;
        }

        if ($field === 'tiktok') {
            return 'https://www.tiktok.com/@' . $handle;
        }

        if ($field === 'linkedin') {
            if (str_contains($value, 'linkedin.com')) {
                return 'https://' . ltrim($value, '/');
            }

            if (str_starts_with($handle, 'company/') || str_starts_with($handle, 'in/')) {
                return 'https://www.linkedin.com/' . $handle;
            }

            return 'https://www.linkedin.com/in/' . $handle;
        }

        if ($field === 'facebook') {
            if (str_contains($value, 'facebook.com')) {
                return 'https://' . ltrim($value, '/');
            }

            return 'https://www.facebook.com/' . $handle;
        }

        if ($field === 'sosmed_perusahaan' && preg_match('/^[\w.-]+\.[a-z]{2,}/i', $value)) {
            return 'https://' . $value;
        }

        return $value;
    }

    private function normalizeStatusKerja(mixed $value): ?string
    {
        if (! $this->hasValue($value)) {
            return null;
        }

        $normalized = strtolower(trim((string) $value));

        return match (true) {
            str_contains($normalized, 'pns'),
            str_contains($normalized, 'pegawai negeri') => 'PNS',
            str_contains($normalized, 'wirausaha'),
            str_contains($normalized, 'usaha'),
            str_contains($normalized, 'entrepreneur') => 'Wirausaha',
            str_contains($normalized, 'belum') => 'Belum Bekerja',
            default => 'Swasta',
        };
    }

    private function normalizeTrackingStatus(mixed $value): ?string
    {
        if (! $this->hasValue($value)) {
            return null;
        }

        return str_contains(strtolower((string) $value), 'sudah') ? 'Sudah' : 'Belum';
    }

    private function isTrackingComplete(array $payload): bool
    {
        foreach (array_keys($this->trackingFields) as $field) {
            if (! $this->hasValue($payload[$field] ?? null)) {
                return false;
            }
        }

        return true;
    }

    private function hasValue(mixed $value): bool
    {
        return ! is_null($value) && trim((string) $value) !== '';
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATION & SANITIZATION
    |--------------------------------------------------------------------------
    */

    private function validatePayload(Request $request, bool $isUpdate = false): array
    {
        $required = $isUpdate ? 'nullable' : 'required';

        return $request->validate([
            'nama'              => [$required, 'string', 'max:255'],
            'nim'               => ['nullable', 'string', 'max:50'],
            'tahun_masuk'       => ['nullable', 'integer', 'min:1950', 'max:' . (date('Y') + 1)],
            'tanggal_lulus'     => ['nullable', 'string', 'max:50'],
            'fakultas'          => ['nullable', 'string', 'max:255'],
            'prodi'             => ['nullable', 'string', 'max:255'],
            'email'             => ['nullable', 'email', 'max:255'],
            'no_hp'             => ['nullable', 'string', 'max:30'],
            'linkedin'          => ['nullable', 'string', 'max:500'],
            'instagram'         => ['nullable', 'string', 'max:500'],
            'facebook'          => ['nullable', 'string', 'max:500'],
            'tiktok'            => ['nullable', 'string', 'max:500'],
            'tempat_kerja'      => ['nullable', 'string', 'max:255'],
            'alamat_kerja'      => ['nullable', 'string', 'max:500'],
            'posisi'            => ['nullable', 'string', 'max:255'],
            'status_kerja'      => ['nullable', 'string', 'in:PNS,Swasta,Wirausaha,Belum Bekerja'],
            'sosmed_perusahaan' => ['nullable', 'string', 'max:500'],
            'status_tracking'   => ['nullable', 'string', 'in:Sudah,Belum,Sudah Dilacak,Belum Dilacak'],
        ]);
    }

    private function onlyFillable(array $data): array
    {
        $clean = [];
        foreach ($this->fillable as $field) {
            if (array_key_exists($field, $data)) {
                $val = $data[$field];
                $clean[$field] = ($val === '' ? null : $val);
            }
        }
        return $clean;
    }

    private function escapeFilter(string $value): string
    {
        // PostgREST: koma, kurung, titik adalah separator → escape
        return str_replace([',', '(', ')', '*'], ['\,', '\(', '\)', '\*'], $value);
    }

    private function extractError(string $body): string
    {
        $json = json_decode($body, true);
        return $json['message'] ?? $json['hint'] ?? 'Silakan cek log.';
    }
}
