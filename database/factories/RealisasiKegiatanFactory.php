<?php

namespace Database\Factories;

use App\Models\Kerjasama;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\RealisasiKegiatan>
 */
class RealisasiKegiatanFactory extends Factory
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
            'judul_kegiatan' => fake()->sentence(3),
            'tanggal_kegiatan' => fake()->date(),
            'deskripsi' => fake()->paragraph(),
            'anggaran' => fake()->randomFloat(2, 5000000, 100000000),
            'bukti_kegiatan' => null,
        ];
    }
}
