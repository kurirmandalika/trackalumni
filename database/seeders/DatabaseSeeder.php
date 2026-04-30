<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 🔑 ADMIN — untuk kamu yang ngembangin & maintain
        User::updateOrCreate(
            ['email' => 'admin@trackalumni.test'],
            [
                'name'     => 'Administrator',
                'password' => Hash::make('admin12345'),
                'role'     => 'admin',
            ]
        );

        // 👁️  VIEWER — untuk dosen (read-only, tidak bisa CRUD)
        User::updateOrCreate(
            ['email' => 'dosen@trackalumni.test'],
            [
                'name'     => 'Dosen Penguji',
                'password' => Hash::make('dosen12345'),
                'role'     => 'user',
            ]
        );

        $this->command->info('');
        $this->command->info('✅ Seeder berhasil dijalankan!');
        $this->command->info('');
        $this->command->info('═══════════════════════════════════════════');
        $this->command->info('🔑 AKUN LOGIN');
        $this->command->info('═══════════════════════════════════════════');
        $this->command->info('ADMIN  → admin@trackalumni.test / admin12345');
        $this->command->info('DOSEN  → dosen@trackalumni.test / dosen12345');
        $this->command->info('═══════════════════════════════════════════');
    }
}
