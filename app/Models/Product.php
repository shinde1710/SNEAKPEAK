<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
// use Laravel\Scout\Searchable;

class Product extends Model
{
    use HasFactory, SoftDeletes; // Searchable disabled - enable after installing Meilisearch

    protected $fillable = [
        'name',
        'slug',
        'description',
        'materials',
        'fit_notes',
        'brand_id',
        'category_id',
        'gender',
        'sport',
        'base_price',
        'compare_at_price',
        'is_active',
        'is_featured',
        'is_limited_edition',
        'status',
        'launch_date',
        'embargo_date',
        'popularity_score',
        'view_count',
        'video_url',
        'meta_title',
        'meta_description',
        'tags',
    ];

    protected $casts = [
        'base_price' => 'decimal:2',
        'compare_at_price' => 'decimal:2',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'is_limited_edition' => 'boolean',
        'launch_date' => 'datetime',
        'embargo_date' => 'datetime',
        'tags' => 'array',
    ];

    // Relationships
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function collections()
    {
        return $this->belongsToMany(Collection::class, 'collection_product')
            ->withPivot('sort_order')
            ->withTimestamps();
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Scout Searchable
    public function toSearchableArray()
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'brand' => $this->brand->name,
            'category' => $this->category?->name,
            'sku' => $this->variants->pluck('sku')->toArray(),
            'price' => $this->base_price,
            'gender' => $this->gender,
            'sport' => $this->sport,
            'in_stock' => $this->variants->sum('stock_quantity') > 0,
        ];
    }

    // Helper Methods
    public function getPrimaryImage()
    {
        return $this->images()->where('is_primary', true)->first() 
            ?? $this->images()->first();
    }

    public function getAverageRating()
    {
        return $this->reviews()->where('is_approved', true)->avg('rating') ?? 0;
    }

    public function getTotalReviews()
    {
        return $this->reviews()->where('is_approved', true)->count();
    }

    public function isInStock(): bool
    {
        return $this->variants()->where('is_active', true)->sum('stock_quantity') > 0;
    }

    public function getAvailableSizes()
    {
        return $this->variants()
            ->where('is_active', true)
            ->where('stock_quantity', '>', 0)
            ->pluck('size')
            ->unique()
            ->values();
    }

    public function getAvailableColors()
    {
        return $this->variants()
            ->where('is_active', true)
            ->where('stock_quantity', '>', 0)
            ->pluck('color')
            ->unique()
            ->values();
    }

    public function incrementViews()
    {
        $this->increment('view_count');
    }

    public function incrementPopularity(int $points = 1)
    {
        $this->increment('popularity_score', $points);
    }

    public function getDiscountPercentage()
    {
        if (!$this->compare_at_price || $this->compare_at_price <= $this->base_price) {
            return 0;
        }
        
        return round((($this->compare_at_price - $this->base_price) / $this->compare_at_price) * 100);
    }
}
