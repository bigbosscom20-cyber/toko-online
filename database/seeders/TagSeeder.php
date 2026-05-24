<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tag;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = ['promo', 'best-seller', 'new', 'discount', 'limited', 
                 'rekomendasi', 'populer', 'terlaris', 'original', 'garansi'];

        foreach ($tags as $tag) {
            Tag::create(['name' => $tag]);
        }
    }
}