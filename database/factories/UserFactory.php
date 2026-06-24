<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state (skema `user` PRD §6.2).
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => fake()->name(),
            'nik' => fake()->unique()->numerify('################'), // 16 digit
            'alamat' => fake()->address(),
            'email' => fake()->unique()->safeEmail(),
            'no_hp' => '0812'.fake()->unique()->numerify('########'), // cocok regex No. HP ID
            'username' => null,                       // warga default tanpa username (login via NIK/email)
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'masyarakat',
            'aktif' => true,
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * State: akun admin (Sekretaris Desa) — punya username.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin',
            'username' => fake()->unique()->userName(),
        ]);
    }

    /**
     * State: akun nonaktif (tak bisa login).
     */
    public function nonaktif(): static
    {
        return $this->state(fn (array $attributes) => [
            'aktif' => false,
        ]);
    }
}
