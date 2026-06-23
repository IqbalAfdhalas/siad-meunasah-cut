<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin default (Sekretaris Desa) — dibuat via seeder, bukan registrasi publik (A2).
        // Idempotent: tidak menimpa bila sudah ada.
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'nama' => 'Sekretaris Desa',
                'nik' => '1101010101010001',
                'alamat' => 'Kantor Keuchik Desa Meunasah Cut',
                'email' => 'admin@meunasahcut.test',
                'no_hp' => '081234567890',
                'password' => 'admin12345', // di-hash otomatis (cast 'hashed')
                'role' => 'admin',
            ]
        );

        // Jenis surat awal (Fase 1).
        $this->call(JenisSuratSeeder::class);
    }
}
