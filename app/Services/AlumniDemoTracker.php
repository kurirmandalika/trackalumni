<?php

namespace App\Services;

class AlumniDemoTracker
{
    public const TRACKING_FIELDS = [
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

    public function payloadFor(array $row): array
    {
        $seed = $this->seed($row);
        $slug = $this->slug($row['nama'] ?? 'alumni');
        $id = (string) ($row['id'] ?? ($seed % 1000000));
        $nim = preg_replace('/\D+/', '', (string) ($row['nim'] ?? '')) ?: $id;
        $work = $this->workProfile($row, $seed);

        $payload = [
            'email'             => $this->value($row, 'email', "{$slug}.{$id}@alumni-demo.invalid"),
            'no_hp'             => $this->value($row, 'no_hp', '+62800' . str_pad((string) (($seed % 900000000) + 100000000), 9, '0', STR_PAD_LEFT)),
            'linkedin'          => $this->value($row, 'linkedin', "https://www.linkedin.com/in/trackalumni-demo-{$id}"),
            'instagram'         => $this->value($row, 'instagram', "https://www.instagram.com/trackalumni.demo.{$id}"),
            'facebook'          => $this->value($row, 'facebook', "https://www.facebook.com/trackalumni.demo.{$id}"),
            'tiktok'            => $this->value($row, 'tiktok', "https://www.tiktok.com/@trackalumni.demo.{$id}"),
            'tempat_kerja'      => $this->value($row, 'tempat_kerja', $work['company']),
            'alamat_kerja'      => $this->value($row, 'alamat_kerja', $work['address']),
            'posisi'            => $this->value($row, 'posisi', $work['position']),
            'status_kerja'      => $this->value($row, 'status_kerja', $work['status']),
            'sosmed_perusahaan' => $this->value($row, 'sosmed_perusahaan', $work['social']),
        ];

        $payload['status_tracking'] = $this->hadMissingTrackingData($row) ? 'Sudah (Demo)' : $this->value($row, 'status_tracking', 'Sudah');

        return $payload;
    }

    public function hadMissingTrackingData(array $row): bool
    {
        foreach (array_keys(self::TRACKING_FIELDS) as $field) {
            if (! $this->filled($row[$field] ?? null)) {
                return true;
            }
        }

        return false;
    }

    private function value(array $row, string $key, string $fallback): string
    {
        return $this->filled($row[$key] ?? null) ? trim((string) $row[$key]) : $fallback;
    }

    private function workProfile(array $row, int $seed): array
    {
        $status = match ($seed % 10) {
            0, 1 => 'PNS',
            2, 3 => 'Wirausaha',
            default => 'Swasta',
        };

        $prodi = strtolower((string) ($row['prodi'] ?? ''));

        $profiles = [
            'teknik' => [
                'company' => 'PT Nusantara Engineering Digital',
                'position' => 'Project Engineer',
            ],
            'informatika' => [
                'company' => 'PT Solusi Data Indonesia',
                'position' => 'Software Engineer',
            ],
            'komputer' => [
                'company' => 'PT Solusi Data Indonesia',
                'position' => 'IT Analyst',
            ],
            'ekonomi' => [
                'company' => 'PT Mandiri Finansial Nusantara',
                'position' => 'Finance Analyst',
            ],
            'manajemen' => [
                'company' => 'PT Mandiri Finansial Nusantara',
                'position' => 'Business Development Officer',
            ],
            'hukum' => [
                'company' => 'Kantor Konsultan Hukum Nusantara',
                'position' => 'Legal Officer',
            ],
            'pendidikan' => [
                'company' => 'Dinas Pendidikan Daerah',
                'position' => 'Tenaga Pendidik',
            ],
        ];

        $profile = ['company' => 'PT Alumni Karya Nusantara', 'position' => 'Staff Profesional'];

        foreach ($profiles as $keyword => $candidate) {
            if (str_contains($prodi, $keyword)) {
                $profile = $candidate;
                break;
            }
        }

        if ($status === 'PNS') {
            $profile = [
                'company' => 'Instansi Pemerintah Daerah',
                'position' => 'Analis Pelayanan Publik',
            ];
        }

        if ($status === 'Wirausaha') {
            $profile = [
                'company' => 'Usaha Mandiri Alumni',
                'position' => 'Founder',
            ];
        }

        $cities = ['Jakarta', 'Bandung', 'Surabaya', 'Yogyakarta', 'Semarang', 'Medan', 'Makassar', 'Denpasar', 'Balikpapan', 'Mataram'];
        $city = $cities[$seed % count($cities)];
        $companySlug = $this->slug($profile['company']);

        return [
            'status' => $status,
            'company' => $profile['company'],
            'position' => $profile['position'],
            'address' => 'Jl. Demo Alumni No. ' . (($seed % 200) + 1) . ', ' . $city,
            'social' => 'https://www.linkedin.com/company/' . $companySlug,
        ];
    }

    private function seed(array $row): int
    {
        return abs(crc32(json_encode([
            $row['id'] ?? null,
            $row['nim'] ?? null,
            $row['nama'] ?? null,
            $row['prodi'] ?? null,
        ])));
    }

    private function slug(string $value): string
    {
        $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $value), '-'));

        return $slug !== '' ? $slug : 'alumni';
    }

    private function filled(mixed $value): bool
    {
        return ! is_null($value) && trim((string) $value) !== '';
    }
}
