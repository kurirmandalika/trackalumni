<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlumniSimpleSeeder extends Seeder
{
    public function run(): void
    {
        $alumni = [
            [
                'nama' => 'Zumroatul Farichah',
                'nim' => '2021001',
                'tahun_masuk' => 2021,
                'tanggal_lulus' => '2025-06-15',
                'fakultas' => 'Teknik',
                'prodi' => 'Teknik Informatika',
                'email' => 'zumroatul.farichah@example.com',
                'no_hp' => '+6281234567890',
                'linkedin' => 'https://linkedin.com/in/zumroatulfarichah',
                'instagram' => 'https://instagram.com/zumroatulfarichah',
                'facebook' => 'https://facebook.com/zumroatulfarichah',
                'tiktok' => null,
                'tempat_kerja' => 'PT. Teknologi Indonesia',
                'alamat_kerja' => 'Jl. Sudirman No. 123, Jakarta Pusat',
                'posisi' => 'Software Engineer',
                'status_kerja' => 'Swasta',
                'sosmed_perusahaan' => 'https://linkedin.com/company/pt-teknologi-indonesia',
                'status_tracking' => 'Sudah',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Tambahkan data alumni lain sesuai kebutuhan
        ];

        DB::table('alumni')->insert($alumni);
    }
}
