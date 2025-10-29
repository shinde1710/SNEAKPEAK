@extends('layouts.app')

@section('title', $product->name . ' - SneakPeak')
@section('description', $product->description)

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
            <li class="breadcrumb-item"><a href="{{ route('brands.show', $product->brand->slug) }}">{{ $product->brand->name }}</a></li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Product Images -->
        <div class="col-lg-6 mb-4">
            <div class="image-gallery">
                <div class="gallery-main">
                    @if($product->images->isNotEmpty())
                        <img src="{{ Storage::url($product->getPrimaryImage()->image_path) }}" alt="{{ $product->name }}" id="mainImage">
                    @else
                        <img src="https://via.placeholder.com/600x600?text={{ urlencode($product->name) }}" alt="{{ $product->name }}">
                    @endif
                </div>
                
                @if($product->images->count() > 1)
                    <div class="gallery-thumbs">
                        @foreach($product->images as $image)
                            <img src="{{ Storage::url($image->image_path) }}" alt="{{ $product->name }}" class="{{ $loop->first ? 'active' : '' }}">
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Product Details -->
        <div class="col-lg-6">
            <div class="mb-2">
                <span class="badge bg-primary">{{ $product->brand->name }}</span>
                @if($product->is_limited_edition)
                    <span class="badge bg-danger">Limited Edition</span>
                @endif
            </div>
            
            <h1 class="h2 fw-bold mb-3">{{ $product->name }}</h1>
            
            <div class="d-flex align-items-center mb-3">
                <div class="rating-stars">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star{{ $i <= $product->getAverageRating() ? '' : '-o' }}"></i>
                    @endfor
                </div>
                <span class="ms-2">({{ $product->getTotalReviews() }} reviews)</span>
            </div>
            
            <div class="price-display mb-4">
                <span class="current-price">₹{{ number_format($product->base_price) }}</span>
                @if($product->compare_at_price)
                    <span class="original-price ms-2">₹{{ number_format($product->compare_at_price) }}</span>
                    <span class="discount-badge ms-2">{{ $product->getDiscountPercentage() }}% OFF</span>
                @endif
            </div>
            
            <p class="mb-4">{{ $product->description }}</p>
            
            @if($product->materials)
                <div class="mb-3">
                    <h6 class="fw-bold">Materials</h6>
                    <p class="text-muted">{{ $product->materials }}</p>
                </div>
            @endif
            
            @if($product->fit_notes)
                <div class="mb-3">
                    <h6 class="fw-bold">Fit Notes</h6>
                    <p class="text-muted">{{ $product->fit_notes }}</p>
                </div>
            @endif
            
            <form action="{{ route('cart.add') }}" method="POST" class="add-to-cart-form">
                @csrf
                <input type="hidden" name="variant_id" id="selected-variant-id" required>
                <input type="hidden" name="quantity" value="1">
                
                <!-- Size Selector -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold mb-0">Select Size</h6>
                    </div>
                    
                    <div class="size-selector">
                        @foreach($product->variants->groupBy('size') as $size => $variants)
                            @php
                                $variant = $variants->first();
                                $inStock = $variant->isInStock();
                            @endphp
                            <div class="size-option {{ !$inStock ? 'disabled' : '' }}" 
                                 data-variant-id="{{ $variant->id }}"
                                 data-stock="{{ $variant->stock_quantity }}">
                                {{ $size }}
                                @if(!$inStock)
                                    <span class="stock-status">Out of Stock</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <div id="sizeError" class="invalid-feedback">Please select a size</div>
                </div>
                
                <!-- Quantity -->
                <div class="mb-4">
                    <h6 class="fw-bold mb-2">Quantity</h6>
                    <div class="input-group quantity-selector">
                        <button class="btn btn-outline-secondary decrement quantity-btn" type="button">-</button>
                        <input type="number" class="form-control text-center" id="quantity" name="quantity" value="1" min="1" max="10">
                        <button class="btn btn-outline-secondary increment quantity-btn" type="button">+</button>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="d-grid gap-2 d-md-flex">
                    <button type="submit" class="btn btn-primary btn-lg flex-grow-1 add-to-cart-btn" disabled>
                        <span class="button-text">
                            <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                        </span>
                        <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                    </button>
                    @auth
                        <button type="button" class="btn btn-outline-secondary btn-lg wishlist-btn">
                            <i class="far fa-heart"></i>
                        </button>
                    @endauth
                </div>
            </form>
            
            @if(!$product->isInStock())
                <div class="alert alert-warning">
                    <strong>Out of Stock</strong>
                    <p class="mb-2">This product is currently unavailable. Get notified when it's back!</p>
                    <form action="{{ route('products.stock-alert', $product) }}" method="POST" class="d-flex gap-2">
                        @csrf
                        <input type="email" name="email" class="form-control" placeholder="Your email" required>
                        <input type="hidden" name="variant_id" value="{{ $product->variants->first()->id }}">
                        <button type="submit" class="btn btn-warning">Notify Me</button>
                    </form>
                </div>
            @endif
            
            <!-- Product Info -->
            <div class="border-top pt-3 mt-4">
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-truck text-primary me-2"></i>
                    <span>Free shipping on orders over ₹2000</span>
                </div>
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-undo text-primary me-2"></i>
                    <span>7-day easy returns</span>
                </div>
                <div class="d-flex align-items-center">
                    <i class="fas fa-shield-alt text-primary me-2"></i>
                    <span>100% Authentic Products</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->isNotEmpty())
        <section class="mt-5">
            <h3 class="fw-bold mb-4">You May Also Like</h3>
            <div class="row g-4">
                @foreach($relatedProducts as $related)
                    <div class="col-6 col-md-3">
                        <div class="card product-card">
                            <a href="{{ route('products.show', $related->slug) }}">
                                @if($related->getPrimaryImage())
                                    <img src="{{ Storage::url($related->getPrimaryImage()->image_path) }}" class="card-img-top" alt="{{ $related->name }}">
                                @else
                                    <img src="https://via.placeholder.com/300x300" class="card-img-top" alt="{{ $related->name }}">
                                @endif
                            </a>
                            <div class="card-body">
                                <p class="text-muted small mb-1">{{ $related->brand->name }}</p>
                                <h6 class="card-title">{{ $related->name }}</h6>
                                <span class="fw-bold">₹{{ number_format($related->base_price) }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>

@push('scripts')
<script src="{{ asset('js/product.js') }}"></script>
<script>
    initImageGallery();
    initSizeSelector();
</script>
@endpush
@endsection
