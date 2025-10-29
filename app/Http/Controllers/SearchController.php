<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->get('q');

        if (empty($query)) {
            return redirect()->route('products.index');
        }

        // Use Scout search if configured, otherwise fallback to database search
        if (config('scout.driver') === 'meilisearch') {
            $products = Product::search($query)
                ->where('is_active', true)
                ->paginate(24);
        } else {
            $products = Product::where('is_active', true)
                ->where(function ($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%")
                      ->orWhere('description', 'LIKE', "%{$query}%")
                      ->orWhereHas('brand', function ($q) use ($query) {
                          $q->where('name', 'LIKE', "%{$query}%");
                      });
                })
                ->with(['brand', 'images'])
                ->paginate(24);
        }

        return view('search.index', compact('products', 'query'));
    }

    public function suggestions(Request $request)
    {
        $query = $request->get('q');

        if (empty($query) || strlen($query) < 2) {
            return response()->json([]);
        }

        $products = Product::where('is_active', true)
            ->where('name', 'LIKE', "%{$query}%")
            ->with('brand')
            ->take(5)
            ->get(['id', 'name', 'slug', 'brand_id']);

        return response()->json($products);
    }
}
