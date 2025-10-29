<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Basketball Shoes',
            'Running Shoes',
            'Lifestyle Sneakers',
            'Training Shoes',
            'Football Boots',
            'Skateboarding Shoes',
            'Tennis Shoes',
            'Walking Shoes',
        ];

        foreach ($categories as $index => $category) {
            Category::create([
                'name' => $category,
                'slug' => Str::slug($category),
                'description' => "Shop {$category} from top brands.",
                'is_active' => true,
                'sort_order' => $index,
            ]);
        }
    }
}
