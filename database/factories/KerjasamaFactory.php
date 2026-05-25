<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Kerjasama>
 */
class KerjasamaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tipe' => 'MoU',
            'parent_id' => null,
            'judul_kerjasama' => $this->faker->sentence(3),
            'nomor_dokumen' => 'DOC/'.$this->faker->bothify('###/??/2026'),
            'mitra' => $this->faker->company(),
            'kategori_mitra' => $this->faker->randomElement(['pemerintah', 'swasta', 'universitas', 'lainnya']),
            'tanggal_mulai' => now()->subDays(10)->toDateString(),
            'tanggal_berakhir' => now()->addYear()->toDateString(),
            'status' => 'proses',
            'ringkasan' => $this->faker->paragraph(),
        ];
    }
}
