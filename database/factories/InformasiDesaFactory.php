<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\InformasiDesa>
 */
class InformasiDesaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'judul' => fake()->sentence(5),
            'isi' => fake()->paragraphs(3, true),
            'gambar' => null,
            'kategori' => 'pengumuman',
            'status' => 'terbit',
            'tanggal_publikasi' => now(),
            'pendaftaran_dibuka' => false,
            'id_user' => User::factory()->admin(),
        ];
    }

    public function draf(): static
    {
        return $this->state(fn () => ['status' => 'draf']);
    }

    public function kegiatanDibuka(): static
    {
        return $this->state(fn () => [
            'kategori' => 'kegiatan',
            'status' => 'terbit',
            'pendaftaran_dibuka' => true,
        ]);
    }
}
