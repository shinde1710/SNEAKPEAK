<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            'Nike',
            'Adidas',
            'New Balance',
            'Puma',
            'Converse',
            'Jordan',
            'Reebok',
            'Vans',
            'Asics',
            'Under Armour',
            'Skechers',
            'Fila',
        ];

        foreach ($brands as $index => $brand) {
            Brand::create([
                'name' => $brand,
                'slug' => Str::slug($brand),
                'description' => "Discover the latest {$brand} sneakers collection.",
                'is_active' => true,
                'sort_order' => $index,
            ]);
        }
    }
}
