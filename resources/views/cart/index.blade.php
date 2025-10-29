@extends('layouts.app')

@section('title', 'Shopping Cart - SneakPeak')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">Shopping Cart</h2>

    @if($cart->items->isEmpty())
        <div class="text-center py-5">
            <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
            <h4>Your cart is empty</h4>
            <p class="text-muted">Add some sneakers to get started!</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary">Continue Shopping</a>
        </div>
    @else
        <div class="row">
            <div class="col-lg-8">
                @foreach($cart->items as $item)
                    <div class="cart-item">
                        <div class="row align-items-center">
                            <div class="col-3 col-md-2">
                                <img src="{{ $item->product->getPrimaryImage() ? Storage::url($item->product->getPrimaryImage()->image_path) : 'https://via.placeholder.com/100' }}" alt="{{ $item->product->name }}" class="img-fluid rounded">
                            </div>
                            <div class="col-9 col-md-10">
                                <div class="row align-items-center">
                                    <div class="col-md-5">
                                        <h6 class="mb-1">{{ $item->product->name }}</h6>
                                        <p class="text-muted small mb-1">{{ $item->product->brand->name }}</p>
                                        <p class="text-muted small mb-0">Size: {{ $item->variant->size }} | Color: {{ $item->variant->color }}</p>
                                    </div>
                                    <div class="col-md-3">
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <div class="input-group input-group-sm" style="max-width: 120px;">
                                                <button class="btn btn-outline-secondary" type="button" onclick="this.nextElementSibling.stepDown(); this.closest('form').submit();">-</button>
                                                <input type="number" class="form-control text-center" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->variant->stock_quantity }}">
                                                <button class="btn btn-outline-secondary" type="button" onclick="this.previousElementSibling.stepUp(); this.closest('form').submit();">+</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="fw-bold mb-0">₹{{ number_format($item->price * $item->quantity) }}</p>
                                    </div>
                                    <div class="col-md-1">
                                        <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link text-danger p-0">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Order Summary</h5>
                        
                        <form action="{{ route('cart.apply-coupon') }}" method="POST" class="mb-3">
                            @csrf
                            <div class="input-group">
                                <input type="text" name="code" class="form-control" placeholder="Coupon code" value="{{ $cart->coupon?->code }}">
                                <button class="btn btn-outline-primary" type="submit">Apply</button>
                            </div>
                        </form>
                        
                        @if($cart->coupon)
                            <div class="alert alert-success d-flex justify-content-between align-items-center">
                                <span>Coupon applied: {{ $cart->coupon->code }}</span>
                                <form action="{{ route('cart.remove-coupon') }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link text-danger p-0">Remove</button>
                                </form>
                            </div>
                        @endif
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span>₹{{ number_format($cart->subtotal) }}</span>
                        </div>
                        
                        @if($cart->discount > 0)
                            <div class="d-flex justify-content-between mb-2 text-success">
                                <span>Discount</span>
                                <span>-₹{{ number_format($cart->discount) }}</span>
                            </div>
                        @endif
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping</span>
                            <span>{{ $cart->shipping > 0 ? '₹' . number_format($cart->shipping) : 'FREE' }}</span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tax (GST)</span>
                            <span>₹{{ number_format($cart->tax) }}</span>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total</strong>
                            <strong class="text-primary">₹{{ number_format($cart->total) }}</strong>
                        </div>
                        
                        <a href="{{ route('checkout.index') }}" class="btn btn-primary w-100 btn-lg">Proceed to Checkout</a>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary w-100 mt-2">Continue Shopping</a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
