@extends('layouts.app')

@section('title', 'Order Confirmed - SneakPeak')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">
            <div class="mb-4">
                <i class="fas fa-check-circle fa-5x text-success"></i>
            </div>
            
            <h1 class="fw-bold mb-3">Order Confirmed!</h1>
            <p class="lead mb-4">Thank you for your purchase. Your order has been successfully placed.</p>
            
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <p class="text-muted mb-1">Order Number</p>
                            <h5 class="fw-bold">{{ $order->order_number }}</h5>
                        </div>
                        <div class="col-md-6 mb-3">
                            <p class="text-muted mb-1">Order Total</p>
                            <h5 class="fw-bold text-primary">₹{{ number_format($order->total) }}</h5>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Payment Method</p>
                            <p class="fw-bold mb-0">{{ ucfirst($order->payment_method) }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Delivery Address</p>
                            <p class="mb-0">{{ $order->shipping_full_name }}<br>{{ $order->shipping_city }}, {{ $order->shipping_state }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            @if($order->loyalty_points_earned > 0)
                <div class="alert alert-success">
                    <i class="fas fa-gift me-2"></i>
                    You earned <strong>{{ $order->loyalty_points_earned }}</strong> loyalty points with this order!
                </div>
            @endif
            
            <div class="d-flex gap-2 justify-content-center">
                <a href="{{ route('orders.show', $order) }}" class="btn btn-primary">View Order Details</a>
                <a href="{{ route('products.index') }}" class="btn btn-outline-primary">Continue Shopping</a>
            </div>
            
            <p class="text-muted mt-4">
                <small>A confirmation email has been sent to {{ auth()->user()->email }}</small>
            </p>
        </div>
    </div>
</div>
@endsection
