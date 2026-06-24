<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pengaduan>
 */
class PengaduanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'id_user' => User::factory(),
            'judul' => fake()->sentence(4),
            'keterangan' => fake()->paragraph(),
            'status' => 'dikirim',
            'tanggal_pengaduan' => now(),
        ];
    }

    public function diproses(): static
    {
        return $this->state(fn () => ['status' => 'diproses']);
    }

    public function selesai(): static
    {
        return $this->state(fn () => ['status' => 'selesai']);
    }
}
