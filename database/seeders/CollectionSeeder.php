<?php

namespace Database\Seeders;

use App\Models\Collection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CollectionSeeder extends Seeder
{
    public function run(): void
    {
        $collections = [
            ['name' => 'New Arrivals', 'featured' => true],
            ['name' => 'Limited Edition', 'featured' => true],
            ['name' => 'Best Sellers', 'featured' => true],
            ['name' => 'Sale', 'featured' => false],
            ['name' => 'Basketball Collection', 'featured' => true],
            ['name' => 'Running Collection', 'featured' => false],
            ['name' => 'Lifestyle Collection', 'featured' => false],
        ];

        foreach ($collections as $index => $collection) {
            Collection::create([
                'name' => $collection['name'],
                'slug' => Str::slug($collection['name']),
                'description' => "Explore our {$collection['name']} collection.",
                'is_active' => true,
                'is_featured' => $collection['featured'],
                'sort_order' => $index,
            ]);
        }
    }
}
