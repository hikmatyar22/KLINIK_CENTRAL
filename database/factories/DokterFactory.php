<?php

namespace Database\Factories;

use App\Models\Dokter;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class DokterFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'nama_lengkap' => 'Perawat '.fake()->name(),
            'username' => fake()->unique()->userName(),
            'password' => static::$password ??= Hash::make('password'),
        ];
    }
}
