<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Perpustakaan;
use App\Models\Buku;

class PerpustakaanSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat 5 perpustakaan
        Perpustakaan::factory(5)->create()->each(function ($perpustakaan) {
            // Setiap perpustakaan memiliki 5 buku
            Buku::factory(5)->create([
                'perpustakaan_id' => $perpustakaan->id
            ]);
        });
    }
}
