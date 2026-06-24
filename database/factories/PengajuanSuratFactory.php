<?php

namespace Database\Factories;

use App\Models\JenisSurat;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PengajuanSurat>
 */
class PengajuanSuratFactory extends Factory
{
    public function definition(): array
    {
        return [
            'id_user' => User::factory(),
            'id_jenis_surat' => JenisSurat::factory(),
            'keperluan' => fake()->sentence(3),
            'keterangan' => fake()->optional()->sentence(),
            'tanggal_pengajuan' => now(),
            'status' => 'menunggu_verifikasi',
            'deadline' => null,
            'file_pendukung' => 'pengajuan/dummy.pdf',
            'catatan_admin' => null,
        ];
    }

    public function disetujui(): static
    {
        return $this->state(fn () => ['status' => 'disetujui', 'deadline' => now()->addDays(3)]);
    }

    public function perluPerbaikan(): static
    {
        return $this->state(fn () => ['status' => 'perlu_perbaikan', 'catatan_admin' => 'Lengkapi berkas.']);
    }
}
