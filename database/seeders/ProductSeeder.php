<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categoryIds = Category::pluck('id')->toArray();
        
        $products = [
            ['name' => 'Laptop Gaming', 'price' => 15000000, 'stock' => 10],
            ['name' => 'Mouse Wireless', 'price' => 250000, 'stock' => 50],
            ['name' => 'Keyboard Mekanik', 'price' => 850000, 'stock' => 30],
            ['name' => 'Monitor 24 Inch', 'price' => 1800000, 'stock' => 15],
            ['name' => 'SSD 1TB', 'price' => 1200000, 'stock' => 25],
            ['name' => 'Kemeja Pria', 'price' => 180000, 'stock' => 100],
            ['name' => 'Kaos Polos', 'price' => 75000, 'stock' => 200],
            ['name' => 'Jaket Hoodie', 'price' => 250000, 'stock' => 50],
            ['name' => 'Celana Jeans', 'price' => 350000, 'stock' => 75],
            ['name' => 'Sepatu Sneakers', 'price' => 500000, 'stock' => 40],
            ['name' => 'Keripik Kentang', 'price' => 15000, 'stock' => 500],
            ['name' => 'Minuman Soda', 'price' => 10000, 'stock' => 300],
            ['name' => 'Coklat Batang', 'price' => 20000, 'stock' => 200],
            ['name' => 'Novel Fiksi', 'price' => 85000, 'stock' => 50],
            ['name' => 'Buku Pelajaran', 'price' => 120000, 'stock' => 30],
            ['name' => 'Alat Tulis', 'price' => 25000, 'stock' => 150],
            ['name' => 'Bola Basket', 'price' => 350000, 'stock' => 20],
            ['name' => 'Raket Badminton', 'price' => 400000, 'stock' => 25],
            ['name' => 'Matras Yoga', 'price' => 200000, 'stock' => 35],
            ['name' => 'Dumbel Set', 'price' => 750000, 'stock' => 15],
        ];

        foreach ($products as $product) {
            Product::create([
                'category_id' => $categoryIds[array_rand($categoryIds)],
                'name' => $product['name'],
                'description' => "Deskripsi untuk {$product['name']}",
                'price' => $product['price'],
                'stock' => $product['stock'],
                'is_active' => true,
            ]);
        }
    }
}