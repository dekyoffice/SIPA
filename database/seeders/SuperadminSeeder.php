<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

/**
 * SuperadminSeeder
 * Membuat akun Superadmin default untuk pertama kali menjalankan sistem.
 * Jalankan dengan: php artisan db:seed --class=SuperadminSeeder
 */
class SuperadminSeeder extends Seeder
{
    public function run(): void
    {
        // Buat akun Superadmin jika belum ada
        User::updateOrCreate(
            ['username' => 'superadmin'],
            [
                'nama_lengkap' => 'Super Administrator',
                'email'        => 'superadmin@sipa.go.id',
                'password'     => Hash::make('Sipa@2026'),
                'role'         => 'SUPERADMIN',
                'nip'          => '000000000000000000',
                'jabatan'      => 'Administrator Sistem',
                'bidang'       => 'Bidang Aptika',
                'is_aktif'     => true,
            ]
        );

        $this->command->info('✅ Akun Superadmin berhasil disiapkan!');
        $this->command->info('   Username : superadmin');
        $this->command->info('   Password : Sipa@2026');
    }
}
