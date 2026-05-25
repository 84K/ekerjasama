<?php

namespace Database\Factories;

use App\Models\Kerjasama;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pic>
 */
class PicFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kerjasama_id' => Kerjasama::factory(),
            'jenis_pic' => fake()->randomElement(['internal', 'eksternal']),
            'nama' => fake()->name(),
            'jabatan' => fake()->jobTitle(),
            'email' => fake()->unique()->safeEmail(),
            'no_telp' => fake()->phoneNumber(),
        ];
    }
}
