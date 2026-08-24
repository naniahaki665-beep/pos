<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::create([
            'name' => 'Makanan',
            'description' => 'Berisi berbagai produk makanan seperti snack, makanan ringan, dan makanan siap saji'
        ]);

        Category::create([
            'name' => 'Minuman',
            'description' => 'Berisi berbagai produk minuman seperti air mineral, jus, kopi, dan minuman kemasan'
        ]);

        Category::create([
            'name' => 'Alat Tulis',
            'description' => 'Berisi perlengkapan alat tulis seperti pensil, pulpen, buku, dan kertas'
        ]);

        Category::create([
            'name' => 'Elektronik',
            'description' => 'Berisi berbagai produk elektronik seperti charger, kabel, dan perangkat elektronik lainnya'
        ]);
    }
}