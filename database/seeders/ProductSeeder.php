<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Get or create brands
        $brands = [
            'nike' => Brand::where('slug', 'nike')->first(),
            'adidas' => Brand::where('slug', 'adidas')->first(),
            'jordan' => Brand::where('slug', 'jordan')->first(),
            'new_balance' => Brand::where('slug', 'new-balance')->first(),
            'puma' => Brand::where('slug', 'puma')->first(),
            'reebok' => Brand::where('slug', 'reebok')->first(),
            'asics' => Brand::where('slug', 'asics')->first(),
            'vans' => Brand::where('slug', 'vans')->first(),
            'yeezy' => Brand::firstOrCreate(
                ['slug' => 'yeezy'],
                ['name' => 'Yeezy', 'description' => 'Kanye West collaboration with Adidas', 'is_active' => true]
            ),
            'balenciaga' => Brand::firstOrCreate(
                ['slug' => 'balenciaga'],
                ['name' => 'Balenciaga', 'description' => 'Luxury fashion brand', 'is_active' => true]
            ),
            'converse' => Brand::firstOrCreate(
                ['slug' => 'converse'],
                ['name' => 'Converse', 'description' => 'Classic American footwear brand', 'is_active' => true]
            ),
            'gucci' => Brand::firstOrCreate(
                ['slug' => 'gucci'],
                ['name' => 'Gucci', 'description' => 'Luxury Italian fashion brand', 'is_active' => true]
            ),
            'prada' => Brand::firstOrCreate(
                ['slug' => 'prada'],
                ['name' => 'Prada', 'description' => 'Luxury Italian fashion brand', 'is_active' => true]
            ),
        ];
        
        // Get or create categories
        $categories = [
            'basketball' => Category::where('slug', 'basketball-shoes')->first(),
            'running' => Category::where('slug', 'running-shoes')->first(),
            'lifestyle' => Category::where('slug', 'lifestyle-sneakers')->first(),
            'skate' => Category::firstOrCreate(
                ['slug' => 'skate-shoes'],
                ['name' => 'Skate Shoes', 'description' => 'Durable shoes for skateboarding', 'is_active' => true]
            ),
            'luxury' => Category::firstOrCreate(
                ['slug' => 'luxury-sneakers'],
                ['name' => 'Luxury Sneakers', 'description' => 'High-end designer sneakers', 'is_active' => true]
            ),
        ];

        // Get or create collections
        $collections = [
            'new_arrivals' => Collection::where('slug', 'new-arrivals')->first(),
            'limited_edition' => Collection::where('slug', 'limited-edition')->first(),
            'best_sellers' => Collection::firstOrCreate(
                ['slug' => 'best-sellers'],
                ['name' => 'Best Sellers', 'description' => 'Our most popular products', 'is_active' => true, 'is_featured' => true]
            ),
            'sale' => Collection::firstOrCreate(
                ['slug' => 'sale'],
                ['name' => 'Sale', 'description' => 'Discounted products', 'is_active' => true]
            ),
            'luxury' => Collection::firstOrCreate(
                ['slug' => 'luxury'],
                ['name' => 'Luxury', 'description' => 'Premium luxury sneakers', 'is_active' => true, 'is_featured' => true]
            ),
        ];

        // Sample Products with image paths
        $products = [
            // Nike
            [
                'name' => 'Nike Air Force 1 \'07',
                'brand_id' => $brands['nike']->id,
                'category_id' => $categories['lifestyle']->id,
                'description' => 'The legend lives on in the Nike Air Force 1 \'07, a modern take on the iconic AF1.',
                'base_price' => 9495,
                'compare_at_price' => 10995,
                'gender' => 'unisex',
                'sport' => 'Lifestyle',
                'is_featured' => true,
                'status' => 'active',
                'collections' => [$collections['best_sellers']->id],
                'variants' => [
                    ['size' => 'UK 7', 'color' => 'White', 'stock_quantity' => 25, 'price' => 9495, 'compare_at_price' => 10995, 'sku' => 'AF1-WHITE-7'],
                    ['size' => 'UK 8', 'color' => 'White', 'stock_quantity' => 30, 'price' => 9495, 'compare_at_price' => 10995, 'sku' => 'AF1-WHITE-8'],
                    ['size' => 'UK 9', 'color' => 'White', 'stock_quantity' => 22, 'price' => 9495, 'compare_at_price' => 10995, 'sku' => 'AF1-WHITE-9'],
                ],
                'images' => [
                    ['image_path' => 'products/nike-air-force-1-white.jpg', 'alt_text' => 'Nike Air Force 1 White', 'is_primary' => true],
                    ['image_path' => 'products/nike-air-force-1-white-side.jpg', 'alt_text' => 'Nike Air Force 1 White Side View'],
                ]
            ],
            
            // Adidas
            [
                'name' => 'Adidas Ultraboost 22',
                'brand_id' => $brands['adidas']->id,
                'category_id' => $categories['running']->id,
                'description' => 'Experience ultimate comfort with Boost cushioning technology.',
                'base_price' => 15995,
                'gender' => 'unisex',
                'sport' => 'Running',
                'is_featured' => true,
                'status' => 'active',
                'collections' => [$collections['best_sellers']->id],
                'variants' => [
                    ['size' => 'UK 8', 'color' => 'Core Black', 'stock_quantity' => 15, 'price' => 15995, 'compare_at_price' => 17995, 'sku' => 'UB22-BLACK-8'],
                    ['size' => 'UK 9', 'color' => 'Core Black', 'stock_quantity' => 20, 'price' => 15995, 'compare_at_price' => 17995, 'sku' => 'UB22-BLACK-9'],
                ],
                'images' => [
                    ['image_path' => 'products/adidas-ultraboost-22-black.jpg', 'alt_text' => 'Adidas Ultraboost 22 Black', 'is_primary' => true],
                    ['image_path' => 'products/adidas-ultraboost-22-detail.jpg', 'alt_text' => 'Adidas Ultraboost 22 Detail'],
                ]
            ],

            // Yeezy
            [
                'name' => 'Adidas Yeezy Boost 350 V2',
                'brand_id' => $brands['yeezy']->id,
                'category_id' => $categories['lifestyle']->id,
                'description' => 'The Yeezy Boost 350 V2 features a Primeknit upper with a full-length Boost midsole.',
                'base_price' => 21995,
                'gender' => 'unisex',
                'sport' => 'Lifestyle',
                'is_featured' => true,
                'is_limited_edition' => true,
                'status' => 'active',
                'collections' => [$collections['limited_edition']->id],
                'variants' => [
                    ['size' => 'UK 8', 'color' => 'Zebra', 'stock_quantity' => 5, 'price' => 21995, 'compare_at_price' => 24995, 'sku' => 'YZY350-ZEBRA-8'],
                    ['size' => 'UK 9', 'color' => 'Zebra', 'stock_quantity' => 8, 'price' => 21995, 'compare_at_price' => 24995, 'sku' => 'YZY350-ZEBRA-9'],
                ],
                'images' => [
                    ['image_path' => 'products/yeezy-350-zebra.jpg', 'alt_text' => 'Yeezy Boost 350 V2 Zebra', 'is_primary' => true],
                    ['image_path' => 'products/yeezy-350-zebra-side.jpg', 'alt_text' => 'Yeezy Boost 350 V2 Zebra Side View'],
                ]
            ],

            // Balenciaga
            [
                'name' => 'Balenciaga Triple S',
                'brand_id' => $brands['balenciaga']->id,
                'category_id' => $categories['luxury']->id,
                'description' => 'The iconic chunky sneaker from Balenciaga with distressed details.',
                'base_price' => 79995,
                'gender' => 'unisex',
                'sport' => 'Lifestyle',
                'is_featured' => true,
                'is_limited_edition' => true,
                'status' => 'active',
                'collections' => [$collections['limited_edition']->id],
                'variants' => [
                    ['size' => 'UK 8', 'color' => 'Black/Red', 'stock_quantity' => 3, 'price' => 79995, 'compare_at_price' => 84995, 'sku' => 'BAL-TRIPLE-8'],
                    ['size' => 'UK 9', 'color' => 'Black/Red', 'stock_quantity' => 4, 'price' => 79995, 'compare_at_price' => 84995, 'sku' => 'BAL-TRIPLE-9'],
                ],
                'images' => [
                    ['image_path' => 'products/balenciaga-triple-s.jpg', 'alt_text' => 'Balenciaga Triple S', 'is_primary' => true],
                    ['image_path' => 'products/balenciaga-triple-s-detail.jpg', 'alt_text' => 'Balenciaga Triple S Detail'],
                ]
            ],
            
            // New Balance
            [
                'name' => 'New Balance 550',
                'brand_id' => $brands['new_balance']->id,
                'category_id' => $categories['lifestyle']->id,
                'description' => 'The New Balance 550 combines retro basketball styling with premium materials.',
                'base_price' => 10995,
                'gender' => 'unisex',
                'sport' => 'Lifestyle',
                'is_featured' => true,
                'status' => 'active',
                'collections' => [$collections['new_arrivals']->id],
                'variants' => [
                    ['size' => 'UK 8', 'color' => 'White/Green', 'stock_quantity' => 10, 'price' => 10995, 'compare_at_price' => 12995, 'sku' => 'NB550-WHITEGREEN-8'],
                    ['size' => 'UK 9', 'color' => 'White/Green', 'stock_quantity' => 12, 'price' => 10995, 'compare_at_price' => 12995, 'sku' => 'NB550-WHITEGREEN-9'],
                ],
                'images' => [
                    ['image_path' => 'products/new-balance-550.jpg', 'alt_text' => 'New Balance 550', 'is_primary' => true],
                    ['image_path' => 'products/new-balance-550-side.jpg', 'alt_text' => 'New Balance 550 Side View'],
                ]
            ],

            // Puma
            [
                'name' => 'Puma RS-X',
                'brand_id' => $brands['puma']->id,
                'category_id' => $categories['lifestyle']->id,
                'description' => 'The Puma RS-X features bold colors and chunky silhouettes inspired by the 80s.',
                'base_price' => 9995,
                'gender' => 'unisex',
                'sport' => 'Lifestyle',
                'is_featured' => true,
                'status' => 'active',
                'collections' => [$collections['best_sellers']->id],
                'variants' => [
                    ['size' => 'UK 8', 'color' => 'Black/Neon', 'stock_quantity' => 8, 'price' => 9995, 'compare_at_price' => 10995, 'sku' => 'PUMA-RSX-BLACK-8'],
                    ['size' => 'UK 9', 'color' => 'Black/Neon', 'stock_quantity' => 10, 'price' => 9995, 'compare_at_price' => 10995, 'sku' => 'PUMA-RSX-BLACK-9'],
                ],
                'images' => [
                    ['image_path' => 'products/puma-rsx.jpg', 'alt_text' => 'Puma RS-X', 'is_primary' => true],
                    ['image_path' => 'products/puma-rsx-detail.jpg', 'alt_text' => 'Puma RS-X Detail'],
                ]
            ],

            // Vans
            [
                'name' => 'Vans Old Skool',
                'brand_id' => $brands['vans']->id,
                'category_id' => $categories['skate']->id,
                'description' => 'The classic Vans Old Skool with the iconic side stripe and durable canvas upper.',
                'base_price' => 6995,
                'gender' => 'unisex',
                'sport' => 'Skate',
                'is_featured' => true,
                'status' => 'active',
                'collections' => [$collections['best_sellers']->id],
                'variants' => [
                    ['size' => 'UK 8', 'color' => 'Black/White', 'stock_quantity' => 15, 'price' => 6995, 'compare_at_price' => 7995, 'sku' => 'VANS-OLD-SKOOL-8'],
                    ['size' => 'UK 9', 'color' => 'Black/White', 'stock_quantity' => 20, 'price' => 6995, 'compare_at_price' => 7995, 'sku' => 'VANS-OLD-SKOOL-9'],
                ],
                'images' => [
                    ['image_path' => 'products/vans-old-skool.jpg', 'alt_text' => 'Vans Old Skool', 'is_primary' => true],
                    ['image_path' => 'products/vans-old-skool-side.jpg', 'alt_text' => 'Vans Old Skool Side View'],
                ]
            ],

            // ASICS
            [
                'name' => 'ASICS Gel-Kayano 28',
                'brand_id' => $brands['asics']->id,
                'category_id' => $categories['running']->id,
                'description' => 'The ASICS Gel-Kayano 28 provides exceptional support and cushioning for long-distance runners.',
                'base_price' => 14995,
                'gender' => 'unisex',
                'sport' => 'Running',
                'is_featured' => true,
                'status' => 'active',
                'collections' => [$collections['new_arrivals']->id],
                'variants' => [
                    ['size' => 'UK 8', 'color' => 'Black/Red', 'stock_quantity' => 4, 'price' => 14995, 'compare_at_price' => 16995, 'sku' => 'ASICS-GEL-8'],
                    ['size' => 'UK 9', 'color' => 'Black/Red', 'stock_quantity' => 3, 'price' => 14995, 'compare_at_price' => 16995, 'sku' => 'ASICS-GEL-9'],
                ],
                'images' => [
                    ['image_path' => 'products/asics-gel-kayano.jpg', 'alt_text' => 'ASICS Gel-Kayano 28', 'is_primary' => true],
                    ['image_path' => 'products/asics-gel-kayano-side.jpg', 'alt_text' => 'ASICS Gel-Kayano 28 Side View'],
                ]
            ],

            // Reebok
            [
                'name' => 'Reebok Club C 85',
                'brand_id' => $brands['reebok']->id,
                'category_id' => $categories['lifestyle']->id,
                'description' => 'The Reebok Club C 85 combines classic tennis styling with premium leather construction.',
                'base_price' => 8995,
                'gender' => 'unisex',
                'sport' => 'Lifestyle',
                'is_featured' => true,
                'status' => 'active',
                'collections' => [$collections['best_sellers']->id],
                'variants' => [
                    ['size' => 'UK 8', 'color' => 'White', 'stock_quantity' => 10, 'price' => 8995, 'compare_at_price' => 9995, 'sku' => 'RBK-CLASSIC-8'],
                    ['size' => 'UK 9', 'color' => 'White', 'stock_quantity' => 12, 'price' => 8995, 'compare_at_price' => 9995, 'sku' => 'RBK-CLASSIC-9'],
                ],
                'images' => [
                    ['image_path' => 'products/reebok-club-c.jpg', 'alt_text' => 'Reebok Club C 85', 'is_primary' => true],
                    ['image_path' => 'products/reebok-club-c-side.jpg', 'alt_text' => 'Reebok Club C 85 Side View'],
                ]
            ],

            // Jordan
            [
                'name' => 'Air Jordan 4 Retro',
                'brand_id' => $brands['jordan']->id,
                'category_id' => $categories['basketball']->id,
                'description' => 'The Air Jordan 4 Retro features a sleek design with mesh panels and unique lace locks.',
                'base_price' => 17995,
                'gender' => 'unisex',
                'sport' => 'Basketball',
                'is_featured' => true,
                'is_limited_edition' => true,
                'status' => 'active',
                'collections' => [$collections['limited_edition']->id],
                'variants' => [
                    ['size' => 'UK 8', 'color' => 'Fire Red', 'stock_quantity' => 6, 'price' => 17995, 'compare_at_price' => 19995, 'sku' => 'JORDAN-4-RETRO-8'],
                    ['size' => 'UK 9', 'color' => 'Fire Red', 'stock_quantity' => 8, 'price' => 17995, 'compare_at_price' => 19995, 'sku' => 'JORDAN-4-RETRO-9'],
                ],
                'images' => [
                    ['image_path' => 'products/jordan-4-retro.jpg', 'alt_text' => 'Air Jordan 4 Retro', 'is_primary' => true],
                    ['image_path' => 'products/jordan-4-retro-side.jpg', 'alt_text' => 'Air Jordan 4 Retro Side View'],
                ]
            ],

            // Converse
            [
                'name' => 'Converse Chuck Taylor All Star',
                'brand_id' => $brands['converse']->id,
                'category_id' => $categories['lifestyle']->id,
                'description' => 'The classic Converse Chuck Taylor All Star with a timeless design.',
                'base_price' => 6995,
                'gender' => 'unisex',
                'sport' => 'Lifestyle',
                'is_featured' => true,
                'status' => 'active',
                'collections' => [$collections['best_sellers']->id],
                'variants' => [
                    ['size' => 'UK 8', 'color' => 'Black', 'stock_quantity' => 15, 'price' => 6995, 'compare_at_price' => 7995, 'sku' => 'CONVERSE-CHUCK-8'],
                    ['size' => 'UK 9', 'color' => 'Black', 'stock_quantity' => 20, 'price' => 6995, 'compare_at_price' => 7995, 'sku' => 'CONVERSE-CHUCK-9'],
                ],
                'images' => [
                    ['image_path' => 'products/converse-chuck-taylor.jpg', 'alt_text' => 'Converse Chuck Taylor All Star', 'is_primary' => true],
                    ['image_path' => 'products/converse-chuck-taylor-side.jpg', 'alt_text' => 'Converse Chuck Taylor All Star Side View'],
                ]
            ],

            // Gucci
            [
                'name' => 'Gucci Ace',
                'brand_id' => $brands['gucci']->id,
                'category_id' => $categories['luxury']->id,
                'description' => 'The Gucci Ace features a sleek design with a bold logo and premium materials.',
                'base_price' => 12995,
                'gender' => 'unisex',
                'sport' => 'Lifestyle',
                'is_featured' => true,
                'status' => 'active',
                'collections' => [$collections['luxury']->id],
                'variants' => [
                    ['size' => 'UK 8', 'color' => 'Black', 'stock_quantity' => 10, 'price' => 12995, 'compare_at_price' => 14995, 'sku' => 'GUCCI-ACE-8'],
                    ['size' => 'UK 9', 'color' => 'Black', 'stock_quantity' => 12, 'price' => 12995, 'compare_at_price' => 14995, 'sku' => 'GUCCI-ACE-9'],
                ],
                'images' => [
                    ['image_path' => 'products/gucci-ace.jpg', 'alt_text' => 'Gucci Ace', 'is_primary' => true],
                    ['image_path' => 'products/gucci-ace-side.jpg', 'alt_text' => 'Gucci Ace Side View'],
                ]
            ],

            // Prada
            [
                'name' => 'Prada Sport',
                'brand_id' => $brands['prada']->id,
                'category_id' => $categories['luxury']->id,
                'description' => 'The Prada Sport features a sleek design with a bold logo and premium materials.',
                'base_price' => 14995,
                'gender' => 'unisex',
                'sport' => 'Lifestyle',
                'is_featured' => true,
                'status' => 'active',
                'collections' => [$collections['luxury']->id],
                'variants' => [
                    ['size' => 'UK 8', 'color' => 'Black', 'stock_quantity' => 10, 'price' => 11995, 'compare_at_price' => 13995, 'sku' => 'PRADA-SPORT-8'],
                    ['size' => 'UK 9', 'color' => 'Black', 'stock_quantity' => 12, 'price' => 11995, 'compare_at_price' => 13995, 'sku' => 'PRADA-SPORT-9'],
                ],
                'images' => [
                    ['image_path' => 'products/prada-sport.jpg', 'alt_text' => 'Prada Sport', 'is_primary' => true],
                    ['image_path' => 'products/prada-sport-side.jpg', 'alt_text' => 'Prada Sport Side View'],
                ]
            ],
        ];

        foreach ($products as $productData) {
            $collections = $productData['collections'] ?? [];
            unset($productData['collections']);
            
            $variants = $productData['variants'] ?? [];
            unset($productData['variants']);
            
            $images = $productData['images'] ?? [];
            unset($productData['images']);
            
            // Generate slug from name
            $productData['slug'] = Str::slug($productData['name']);
            $product = Product::create($productData);
            
            // Attach collections
            if (!empty($collections)) {
                $product->collections()->attach($collections);
            }
            
            // Create variants
            foreach ($variants as $variant) {
                ProductVariant::create(array_merge($variant, ['product_id' => $product->id]));
            }
            
            // Create images
            foreach ($images as $image) {
                ProductImage::create(array_merge($image, ['product_id' => $product->id]));
            }
        }
    }
}
