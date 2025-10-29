<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Collection;
use App\Models\Product;
use App\Models\RecentlyViewed;
use App\Models\StockAlert;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('is_active', true)
            ->where('status', 'active')
            ->with(['brand', 'images', 'variants']);

        // Filters
        if ($request->filled('brand')) {
            $query->whereIn('brand_id', (array) $request->brand);
        }

        if ($request->filled('gender')) {
            $query->whereIn('gender', (array) $request->gender);
        }

        if ($request->filled('sport')) {
            $query->whereIn('sport', (array) $request->sport);
        }

        if ($request->filled('price_min')) {
            $query->where('base_price', '>=', $request->price_min);
        }

        if ($request->filled('price_max')) {
            $query->where('base_price', '<=', $request->price_max);
        }

        if ($request->filled('size')) {
            $query->whereHas('variants', function ($q) use ($request) {
                $q->where('size', $request->size)
                  ->where('stock_quantity', '>', 0);
            });
        }

        if ($request->filled('color')) {
            $query->whereHas('variants', function ($q) use ($request) {
                $q->where('color', $request->color)
                  ->where('stock_quantity', '>', 0);
            });
        }

        if ($request->boolean('in_stock')) {
            $query->whereHas('variants', function ($q) {
                $q->where('stock_quantity', '>', 0);
            });
        }

        // Sorting
        switch ($request->get('sort', 'newest')) {
            case 'price_low':
                $query->orderBy('base_price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('base_price', 'desc');
                break;
            case 'popularity':
                $query->orderBy('popularity_score', 'desc');
                break;
            default:
                $query->latest();
        }

        $products = $query->paginate(24);

        $brands = Brand::where('is_active', true)->get();
        $availableSizes = config('sneakpeak.sizes');
        $availableColors = config('sneakpeak.colors');
        $sports = config('sneakpeak.sports');

        return view('products.index', compact('products', 'brands', 'availableSizes', 'availableColors', 'sports'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->with(['brand', 'category', 'images', 'variants', 'collections', 'reviews.user'])
            ->firstOrFail();

        $product->incrementViews();

        // Track recently viewed
        $this->trackRecentlyViewed($product);

        $relatedProducts = Product::where('brand_id', $product->brand_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->with(['brand', 'images'])
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    public function collection($slug)
    {
        $collection = Collection::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $products = $collection->activeProducts()
            ->with(['brand', 'images'])
            ->paginate(24);

        return view('products.collection', compact('collection', 'products'));
    }

    public function brand($slug)
    {
        $brand = Brand::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $products = $brand->activeProducts()
            ->with(['brand', 'images'])
            ->paginate(24);

        return view('products.brand', compact('brand', 'products'));
    }

    public function stockAlert(Request $request, Product $product)
    {
        $request->validate([
            'email' => 'required|email',
            'variant_id' => 'required|exists:product_variants,id',
        ]);

        StockAlert::create([
            'user_id' => auth()->id(),
            'email' => $request->email,
            'product_id' => $product->id,
            'variant_id' => $request->variant_id,
        ]);

        return back()->with('success', 'We will notify you when this item is back in stock!');
    }

    private function trackRecentlyViewed(Product $product)
    {
        RecentlyViewed::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'session_id' => session()->getId(),
                'product_id' => $product->id,
            ],
            [
                'viewed_at' => now(),
            ]
        );

        // Keep only last 20 viewed items
        if (auth()->check()) {
            $keep = RecentlyViewed::where('user_id', auth()->id())
                ->orderBy('viewed_at', 'desc')
                ->take(20)
                ->pluck('id');

            RecentlyViewed::where('user_id', auth()->id())
                ->whereNotIn('id', $keep)
                ->delete();
        }
    }
}
