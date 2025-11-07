<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PerpustakaanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_perpustakaan' => $this->faker->company() . ' Library',
            'alamat' => $this->faker->streetAddress(),
            'kota' => $this->faker->city(),
        ];
    }
}
