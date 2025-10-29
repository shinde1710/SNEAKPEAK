@extends('layouts.app')

@section('title', 'SneakPeak - Premium Sneaker Store')

@section('content')
<!-- Hero Section -->
<section class="hero-section py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 fade-in-up">
                <h1 class="display-3 fw-bold mb-4">Step Into Style</h1>
                <p class="lead mb-4">Discover the latest drops from Nike, Adidas, Jordan and more. Premium sneakers for every style.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg me-2">Shop New Drops</a>
                <a href="{{ route('products.index', ['is_limited_edition' => 1]) }}" class="btn btn-outline-light btn-lg">Limited Edition</a>
            </div>
            <div class="col-lg-6 slide-in-left">
                <img src="https://via.placeholder.com/600x400?text=Hero+Sneaker" alt="Featured Sneaker" class="img-fluid rounded shadow-lg">
            </div>
        </div>
    </div>
</section>

<!-- Featured Collections -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Featured Collections</h2>
        <div class="row g-4">
            @foreach($featuredCollections as $collection)
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 hover-shadow">
                        <div class="card-body text-center">
                            <i class="fas fa-layer-group fa-3x text-primary mb-3"></i>
                            <h5 class="card-title">{{ $collection->name }}</h5>
                            <p class="card-text text-muted">{{ $collection->description }}</p>
                            <a href="{{ route('collections.show', $collection->slug) }}" class="btn btn-outline-primary">Explore</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Featured Sneakers</h2>
            <a href="{{ route('products.index') }}" class="btn btn-link">View All <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
        
        <div class="row g-4">
            @foreach($featuredProducts as $product)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card h-100 product-card">
                        @if($product->getPrimaryImage())
                            <img src="{{ Storage::url($product->getPrimaryImage()->image_path) }}" class="card-img-top" alt="{{ $product->name }}">
                        @else
                            <img src="https://via.placeholder.com/300x300?text={{ urlencode($product->name) }}" class="card-img-top" alt="{{ $product->name }}">
                        @endif
                        
                        @if($product->is_limited_edition)
                            <span class="badge bg-danger position-absolute top-0 start-0 m-2">Limited</span>
                        @endif
                        
                        <div class="card-body">
                            <p class="text-muted small mb-1">{{ $product->brand->name }}</p>
                            <h6 class="card-title">{{ $product->name }}</h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="fw-bold">₹{{ number_format($product->base_price) }}</span>
                                    @if($product->compare_at_price)
                                        <span class="text-muted text-decoration-line-through small ms-1">₹{{ number_format($product->compare_at_price) }}</span>
                                    @endif
                                </div>
                            </div>
                            <a href="{{ route('products.show', $product->slug) }}" class="btn btn-primary btn-sm w-100 mt-2">View Details</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Brands Carousel -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Shop by Brand</h2>
        <div class="row g-4 text-center">
            @foreach($brands->take(6) as $brand)
                <div class="col-4 col-md-2">
                    <a href="{{ route('brands.show', $brand->slug) }}" class="text-decoration-none">
                        <div class="p-3 border rounded hover-shadow">
                            <h5 class="mb-0">{{ $brand->name }}</h5>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Features -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <i class="fas fa-shipping-fast fa-3x text-primary mb-3"></i>
                <h5>Free Shipping</h5>
                <p class="text-muted">On orders over ₹2000</p>
            </div>
            <div class="col-md-3">
                <i class="fas fa-undo fa-3x text-primary mb-3"></i>
                <h5>Easy Returns</h5>
                <p class="text-muted">7-day return policy</p>
            </div>
            <div class="col-md-3">
                <i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>
                <h5>100% Authentic</h5>
                <p class="text-muted">Guaranteed genuine products</p>
            </div>
            <div class="col-md-3">
                <i class="fas fa-headset fa-3x text-primary mb-3"></i>
                <h5>24/7 Support</h5>
                <p class="text-muted">Always here to help</p>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .hero-section {
        min-height: 500px;
        display: flex;
        align-items: center;
    }
    
    .product-card {
        transition: transform 0.3s ease;
    }
    
    .product-card:hover {
        transform: translateY(-5px);
    }
    
    .hover-shadow:hover {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }
</style>
@endpush
