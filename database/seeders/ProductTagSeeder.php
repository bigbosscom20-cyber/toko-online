<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Tag;

class ProductTagSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();
        $tagIds = Tag::pluck('id')->toArray();
        
        foreach ($products as $product) {
            // Setiap produk punya 1-3 tag secara random
            $randomKeys = (array) array_rand($tagIds, rand(1, 3));
            $selectedTagIds = array_map(fn($key) => $tagIds[$key], $randomKeys);
            $product->tags()->attach($selectedTagIds);
        }
    }
}