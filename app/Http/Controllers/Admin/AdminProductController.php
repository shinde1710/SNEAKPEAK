<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['brand', 'category', 'images'])
            ->latest()
            ->paginate(20);

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $brands = Brand::where('is_active', true)->get();
        $categories = Category::where('is_active', true)->get();
        $collections = Collection::where('is_active', true)->get();

        return view('admin.products.create', compact('brands', 'categories', 'collections'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'brand_id' => 'required|exists:brands,id',
            'description' => 'nullable|string',
            'base_price' => 'required|numeric|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'gender' => 'required|in:men,women,unisex,kids',
            'images.*' => 'nullable|image|max:2048',
        ]);

        $product = Product::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . Str::random(6),
            'description' => $request->description,
            'materials' => $request->materials,
            'fit_notes' => $request->fit_notes,
            'brand_id' => $request->brand_id,
            'category_id' => $request->category_id,
            'gender' => $request->gender,
            'sport' => $request->sport,
            'base_price' => $request->base_price,
            'compare_at_price' => $request->compare_at_price,
            'is_featured' => $request->boolean('is_featured'),
            'is_limited_edition' => $request->boolean('is_limited_edition'),
            'status' => $request->status ?? 'draft',
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'tags' => $request->tags ? explode(',', $request->tags) : null,
        ]);

        // Handle images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'sort_order' => $index,
                    'is_primary' => $index === 0,
                ]);
            }
        }

        // Attach collections
        if ($request->filled('collections')) {
            $product->collections()->attach($request->collections);
        }

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully!');
    }

    public function edit(Product $product)
    {
        $brands = Brand::where('is_active', true)->get();
        $categories = Category::where('is_active', true)->get();
        $collections = Collection::where('is_active', true)->get();

        return view('admin.products.edit', compact('product', 'brands', 'categories', 'collections'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'brand_id' => 'required|exists:brands,id',
            'base_price' => 'required|numeric|min:0',
        ]);

        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'materials' => $request->materials,
            'fit_notes' => $request->fit_notes,
            'brand_id' => $request->brand_id,
            'category_id' => $request->category_id,
            'gender' => $request->gender,
            'sport' => $request->sport,
            'base_price' => $request->base_price,
            'compare_at_price' => $request->compare_at_price,
            'is_featured' => $request->boolean('is_featured'),
            'is_limited_edition' => $request->boolean('is_limited_edition'),
            'status' => $request->status,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
        ]);

        // Update collections
        if ($request->filled('collections')) {
            $product->collections()->sync($request->collections);
        }

        return back()->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully!');
    }

    public function addVariant(Request $request, Product $product)
    {
        $request->validate([
            'sku' => 'required|unique:product_variants,sku',
            'size' => 'required|string',
            'color' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
        ]);

        ProductVariant::create([
            'product_id' => $product->id,
            'sku' => $request->sku,
            'barcode' => $request->barcode,
            'size' => $request->size,
            'color' => $request->color,
            'price' => $request->price,
            'compare_at_price' => $request->compare_at_price,
            'stock_quantity' => $request->stock_quantity,
            'low_stock_threshold' => $request->low_stock_threshold ?? 5,
            'warehouse_location' => $request->warehouse_location,
        ]);

        return back()->with('success', 'Variant added successfully!');
    }

    public function collections()
    {
        $collections = Collection::latest()->paginate(20);
        return view('admin.collections.index', compact('collections'));
    }

    public function storeCollection(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Collection::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'is_active' => $request->boolean('is_active', true),
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return back()->with('success', 'Collection created successfully!');
    }
}
