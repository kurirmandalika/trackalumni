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
                'pns'        => $this->countRows(['status_kerja' => 'ilike.pns']),
                'swasta'     => $this->countRows(['status_kerja' => 'ilike.swasta']),
                'wirausaha'  => $this->countRows(['status_kerja' => 'ilike.wirausaha']),
                'tracked'    => $this->countRows(['status_tracking' => 'ilike.sudah']),
            ];
        });

        $stats['belum_kerja']   = max($stats['total'] - ($stats['pns'] + $stats['swasta'] + $stats['wirausaha']), 0);
        $stats['belum_tracked'] = max($stats['total'] - $stats['tracked'], 0);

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
                'pns'           => $this->countRows(['status_kerja' => 'ilike.pns']),
                'swasta'        => $this->countRows(['status_kerja' => 'ilike.swasta']),
                'wirausaha'     => $this->countRows(['status_kerja' => 'ilike.wirausaha']),
                'tracked'       => $this->countRows(['status_tracking' => 'ilike.sudah']),
                'ada_linkedin'  => $this->countRows(['linkedin'  => 'not.is.null']),
                'ada_instagram' => $this->countRows(['instagram' => 'not.is.null']),
                'ada_facebook'  => $this->countRows(['facebook'  => 'not.is.null']),
                'ada_tiktok'    => $this->countRows(['tiktok'    => 'not.is.null']),
                'ada_email'     => $this->countRows(['email'     => 'not.is.null']),
                'ada_nohp'      => $this->countRows(['no_hp'     => 'not.is.null']),
            ];
        });

        $stats['belum_kerja']   = max($stats['total'] - ($stats['pns'] + $stats['swasta'] + $stats['wirausaha']), 0);
        $stats['belum_tracked'] = max($stats['total'] - $stats['tracked'], 0);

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
        $page         = max((int) $request->get('page', 1), 1);
        $offset       = ($page - 1) * $this->perPage;

        $query = [
            'select' => '*',
            'order'  => 'id.desc',
            'limit'  => $this->perPage,
            'offset' => $offset,
        ];

        // Multi-field search (nama, nim, email, prodi)
        if ($search !== '') {
            $s = $this->escapeFilter($search);
            $query['or'] = "(nama.ilike.*{$s}*,nim.ilike.*{$s}*,email.ilike.*{$s}*,prodi.ilike.*{$s}*)";
        }

        if ($statusKerja !== '') {
            $query['status_kerja'] = 'ilike.' . $statusKerja;
        }

        if ($tracking !== '') {
            $query['status_tracking'] = 'ilike.' . $tracking;
        }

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
                'error'           => 'Gagal memuat data dari Supabase. Cek koneksi & API key.',
            ]);
        }

        $rows  = $response->json() ?? [];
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

        return view('alumni.show', ['data' => $data[0]]);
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
        $payload   = $this->onlyFillable($validated);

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
        $payload   = $this->onlyFillable($validated);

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
            'status_tracking'   => ['nullable', 'string', 'in:Sudah,Belum'],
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
