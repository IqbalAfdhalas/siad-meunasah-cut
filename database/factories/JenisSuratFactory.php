<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\JenisSurat>
 */
class JenisSuratFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_surat' => 'Surat '.fake()->unique()->words(2, true),
            'keterangan' => fake()->sentence(),
        ];
    }
}
