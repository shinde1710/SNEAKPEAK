@extends('layouts.app')

@section('title', 'Shop Sneakers - SneakPeak')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <!-- Filters Sidebar -->
        <div class="col-lg-3 d-none d-lg-block">
            <div class="filter-sidebar">
                <h5 class="fw-bold mb-3">Filters</h5>
                
                <form method="GET" action="{{ route('products.index') }}">
                    <!-- Brand Filter -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-2">Brand</h6>
                        @foreach($brands as $brand)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="brand[]" value="{{ $brand->id }}" id="brand{{ $brand->id }}" {{ in_array($brand->id, (array)request('brand')) ? 'checked' : '' }}>
                                <label class="form-check-label" for="brand{{ $brand->id }}">{{ $brand->name }}</label>
                            </div>
                        @endforeach
                    </div>

                    <!-- Gender Filter -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-2">Gender</h6>
                        @foreach(['men' => 'Men', 'women' => 'Women', 'unisex' => 'Unisex', 'kids' => 'Kids'] as $value => $label)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="gender[]" value="{{ $value }}" id="gender{{ $value }}" {{ in_array($value, (array)request('gender')) ? 'checked' : '' }}>
                                <label class="form-check-label" for="gender{{ $value }}">{{ $label }}</label>
                            </div>
                        @endforeach
                    </div>

                    <!-- Size Filter -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-2">Size</h6>
                        <select class="form-select" name="size">
                            <option value="">All Sizes</option>
                            @foreach($availableSizes as $size)
                                <option value="{{ $size }}" {{ request('size') == $size ? 'selected' : '' }}>{{ $size }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Price Range -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-2">Price Range</h6>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="number" class="form-control form-control-sm" name="price_min" placeholder="Min" value="{{ request('price_min') }}">
                            </div>
                            <div class="col-6">
                                <input type="number" class="form-control form-control-sm" name="price_max" placeholder="Max" value="{{ request('price_max') }}">
                            </div>
                        </div>
                    </div>

                    <!-- In Stock -->
                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="in_stock" value="1" id="in_stock" {{ request('in_stock') ? 'checked' : '' }}>
                            <label class="form-check-label" for="in_stock">In Stock Only</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Apply Filters</button>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary w-100 mt-2">Clear All</a>
                </form>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold mb-0">All Sneakers</h4>
                    <p class="text-muted mb-0">{{ $products->total() }} products found</p>
                </div>
                
                <div class="d-flex gap-2">
                    <select class="form-select form-select-sm" onchange="window.location.href='?sort=' + this.value">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest</option>
                        <option value="popularity" {{ request('sort') == 'popularity' ? 'selected' : '' }}>Most Popular</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                </div>
            </div>

            <div class="row g-4">
                @forelse($products as $product)
                    <div class="col-6 col-md-4">
                        <div class="card h-100 product-card">
                            <a href="{{ route('products.show', $product->slug) }}">
                                @if($product->getPrimaryImage())
                                    <img src="{{ Storage::url($product->getPrimaryImage()->image_path) }}" class="card-img-top" alt="{{ $product->name }}">
                                @else
                                    <img src="https://via.placeholder.com/300x300?text={{ urlencode($product->name) }}" class="card-img-top" alt="{{ $product->name }}">
                                @endif
                            </a>
                            
                            @if($product->is_limited_edition)
                                <span class="badge bg-danger position-absolute top-0 start-0 m-2">Limited</span>
                            @endif
                            
                            @if($product->getDiscountPercentage() > 0)
                                <span class="badge bg-warning position-absolute top-0 end-0 m-2">-{{ $product->getDiscountPercentage() }}%</span>
                            @endif
                            
                            <div class="card-body">
                                <p class="text-muted small mb-1">{{ $product->brand->name }}</p>
                                <h6 class="card-title">{{ $product->name }}</h6>
                                
                                <div class="d-flex align-items-center mb-2">
                                    <div class="rating-stars small">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star{{ $i <= $product->getAverageRating() ? '' : '-o' }}"></i>
                                        @endfor
                                    </div>
                                    <span class="text-muted small ms-2">({{ $product->getTotalReviews() }})</span>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="fw-bold">₹{{ number_format($product->base_price) }}</span>
                                        @if($product->compare_at_price)
                                            <span class="text-muted text-decoration-line-through small ms-1">₹{{ number_format($product->compare_at_price) }}</span>
                                        @endif
                                    </div>
                                </div>
                                
                                @if(!$product->isInStock())
                                    <span class="badge bg-secondary mt-2">Out of Stock</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <h5>No products found</h5>
                        <p class="text-muted">Try adjusting your filters</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-5">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
