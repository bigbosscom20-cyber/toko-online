<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Elektronik', 'description' => 'Produk elektronik dan gadget'],
            ['name' => 'Pakaian', 'description' => 'Pakaian pria, wanita, dan anak'],
            ['name' => 'Makanan', 'description' => 'Makanan ringan dan minuman'],
            ['name' => 'Buku', 'description' => 'Buku dan alat tulis'],
            ['name' => 'Olahraga', 'description' => 'Peralatan olahraga'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}