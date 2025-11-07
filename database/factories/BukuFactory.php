<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Perpustakaan;

class BukuFactory extends Factory
{
    public function definition(): array
    {
        return [
            'perpustakaan_id' => Perpustakaan::factory(),
            'judul' => $this->faker->sentence(3),
            'pengarang' => $this->faker->name(),
            'tahun_terbit' => $this->faker->year(),
        ];
    }
}
