<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Fresh & Citrus', 'slug' => 'fresh-citrus'],
            ['name' => 'Woody & Earthy', 'slug' => 'woody-earthy'],
            ['name' => 'Sweet & Floral', 'slug' => 'sweet-floral'],
            ['name' => 'Limited Edition', 'slug' => 'limited-edition'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}