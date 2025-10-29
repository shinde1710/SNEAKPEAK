@extends('layouts.app')

@section('title', 'Checkout - SneakPeak')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">Checkout</h2>

    <div class="row">
        <div class="col-lg-8">
            <form action="{{ route('checkout.process') }}" method="POST">
                @csrf
                
                <!-- Shipping Address -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Shipping Address</h5>
                        
                        @if($addresses->isNotEmpty())
                            <div class="mb-3">
                                <label class="form-label">Select Saved Address</label>
                                <select class="form-select" id="savedAddress" onchange="fillAddress(this.value)">
                                    <option value="">Enter new address</option>
                                    @foreach($addresses as $address)
                                        <option value="{{ $address->id }}" {{ $address->is_default ? 'selected' : '' }}>
                                            {{ $address->full_name }}, {{ $address->address_line_1 }}, {{ $address->city }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <input type="text" name="shipping_full_name" class="form-control" placeholder="Full Name" value="{{ $defaultAddress?->full_name ?? old('shipping_full_name') }}" required>
                            </div>
                            <div class="col-md-6">
                                <input type="tel" name="shipping_phone" class="form-control" placeholder="Phone Number" value="{{ $defaultAddress?->phone ?? old('shipping_phone') }}" required>
                            </div>
                            <div class="col-12">
                                <input type="text" name="shipping_address_line_1" class="form-control" placeholder="Address Line 1" value="{{ $defaultAddress?->address_line_1 ?? old('shipping_address_line_1') }}" required>
                            </div>
                            <div class="col-12">
                                <input type="text" name="shipping_address_line_2" class="form-control" placeholder="Address Line 2 (Optional)" value="{{ $defaultAddress?->address_line_2 ?? old('shipping_address_line_2') }}">
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="shipping_city" class="form-control" placeholder="City" value="{{ $defaultAddress?->city ?? old('shipping_city') }}" required>
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="shipping_state" class="form-control" placeholder="State" value="{{ $defaultAddress?->state ?? old('shipping_state') }}" required>
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="shipping_pincode" class="form-control" placeholder="Pincode" value="{{ $defaultAddress?->pincode ?? old('shipping_pincode') }}" required>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Payment Method</h5>
                        
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="payment_method" id="razorpay" value="razorpay" checked>
                            <label class="form-check-label" for="razorpay">
                                <strong>Razorpay</strong> - Credit/Debit Card, UPI, Wallets
                            </label>
                        </div>
                        
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="payment_method" id="stripe" value="stripe">
                            <label class="form-check-label" for="stripe">
                                <strong>Stripe</strong> - Credit/Debit Card
                            </label>
                        </div>
                        
                        @if(config('sneakpeak.payment.cod_enabled') && $cart->total <= config('sneakpeak.payment.cod_max_amount'))
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod">
                                <label class="form-check-label" for="cod">
                                    <strong>Cash on Delivery</strong>
                                </label>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Customer Notes -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Order Notes (Optional)</h5>
                        <textarea name="customer_notes" class="form-control" rows="3" placeholder="Any special instructions for delivery?"></textarea>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100">Place Order</button>
            </form>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">
            <div class="card sticky-top" style="top: 80px;">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Order Summary</h5>
                    
                    @foreach($cart->items as $item)
                        <div class="d-flex mb-2">
                            <img src="{{ $item->product->getPrimaryImage() ? Storage::url($item->product->getPrimaryImage()->image_path) : 'https://via.placeholder.com/60' }}" alt="{{ $item->product->name }}" class="rounded me-2" style="width: 60px; height: 60px; object-fit: cover;">
                            <div class="flex-grow-1">
                                <p class="mb-0 small">{{ $item->product->name }}</p>
                                <p class="text-muted small mb-0">{{ $item->variant->size }} × {{ $item->quantity }}</p>
                            </div>
                            <span class="fw-bold">₹{{ number_format($item->price * $item->quantity) }}</span>
                        </div>
                    @endforeach
                    
                    <hr>
                    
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
                        <span>Tax</span>
                        <span>₹{{ number_format($cart->tax) }}</span>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between">
                        <strong>Total</strong>
                        <strong class="text-primary">₹{{ number_format($cart->total) }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
