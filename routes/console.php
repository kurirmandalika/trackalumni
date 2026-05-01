<?php

use App\Services\AlumniDemoTracker;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Symfony\Component\Console\Command\Command;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('alumni:demo-track {--limit=0 : Maksimal row yang diproses, 0 berarti semua} {--batch=500 : Jumlah row per batch} {--dry-run : Simulasi tanpa update Supabase}', function (AlumniDemoTracker $tracker) {
    $baseUrl = rtrim((string) config('services.supabase.url'), '/') . '/rest/v1';
    $apiKey = (string) config('services.supabase.key');
    $table = (string) config('services.supabase.table', 'alumni');
    $limit = max((int) $this->option('limit'), 0);
    $batchSize = min(max((int) $this->option('batch'), 1), 1000);
    $dryRun = (bool) $this->option('dry-run');

    if ($baseUrl === '/rest/v1' || $apiKey === '') {
        $this->error('SUPABASE_URL atau SUPABASE_KEY belum diset.');
        return Command::FAILURE;
    }

    $headers = [
        'apikey' => $apiKey,
        'Authorization' => 'Bearer ' . $apiKey,
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',
    ];

    $select = implode(',', array_merge(['id', 'nama', 'nim', 'prodi'], array_keys(AlumniDemoTracker::TRACKING_FIELDS), ['status_tracking']));
    $processed = 0;
    $updated = 0;
    $offset = 0;

    $this->info(($dryRun ? 'Simulasi' : 'Mulai') . " auto-track demo Supabase table [{$table}]...");

    while (true) {
        $take = $limit > 0 ? min($batchSize, $limit - $processed) : $batchSize;

        if ($take <= 0) {
            break;
        }

        $response = Http::withHeaders($headers)->get($baseUrl . '/' . $table, [
            'select' => $select,
            'order' => 'id.asc',
            'limit' => $take,
            'offset' => $offset,
        ]);

        if ($response->failed()) {
            $this->error('Gagal membaca data Supabase: ' . $response->body());
            return Command::FAILURE;
        }

        $rows = $response->json() ?? [];

        if (count($rows) === 0) {
            break;
        }

        $payload = [];

        foreach ($rows as $row) {
            $processed++;

            if (! $tracker->hadMissingTrackingData($row)) {
                continue;
            }

            $payload[] = ['id' => $row['id']] + $tracker->payloadFor($row);
        }

        if (! $dryRun && count($payload) > 0) {
            $update = Http::withHeaders($headers + [
                'Prefer' => 'resolution=merge-duplicates,return=minimal',
            ])->post($baseUrl . '/' . $table . '?on_conflict=id', $payload);

            if ($update->failed()) {
                $this->error('Gagal update batch offset ' . $offset . ': ' . $update->body());
                return Command::FAILURE;
            }
        }

        $updated += count($payload);
        $this->line("Batch offset {$offset}: baca " . count($rows) . ', perlu update ' . count($payload));

        if (count($rows) < $take || ($limit > 0 && $processed >= $limit)) {
            break;
        }

        $offset += $take;
    }

    if (! $dryRun) {
        Cache::forget('alumni.dashboard');
        Cache::forget('alumni.statistik');
    }

    $this->info(($dryRun ? 'Simulasi selesai.' : 'Auto-track demo selesai.') . " Diproses: {$processed}, diupdate: {$updated}.");

    return Command::SUCCESS;
})->purpose('Mengisi data tracking alumni kosong dengan data demo sintetis untuk kebutuhan presentasi.');
