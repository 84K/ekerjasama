<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LampiranKerjasama>
 */
class LampiranKerjasamaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kerjasama_id' => \App\Models\Kerjasama::factory(),
            'nama_lampiran' => $this->faker->word().'.pdf',
            'file_path' => 'lampiran-kerjasama/'.$this->faker->uuid().'.pdf',
            'file_size' => $this->faker->numberBetween(100000, 5000000),
            'mime_type' => 'application/pdf',
        ];
    }
}
