@extends('layouts.app')

@section('title', 'My Orders - SneakPeak')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">My Orders</h2>

    @forelse($orders as $order)
        <div class="card mb-3">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-3">
                        <p class="text-muted small mb-1">Order Number</p>
                        <h6 class="fw-bold">{{ $order->order_number }}</h6>
                        <p class="text-muted small mb-0">{{ $order->created_at->format('M d, Y') }}</p>
                    </div>
                    <div class="col-md-2">
                        <p class="text-muted small mb-1">Total</p>
                        <h6 class="fw-bold">₹{{ number_format($order->total) }}</h6>
                    </div>
                    <div class="col-md-2">
                        <p class="text-muted small mb-1">Payment</p>
                        <span class="badge bg-{{ $order->payment_status === 'completed' ? 'success' : 'warning' }}">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </div>
                    <div class="col-md-3">
                        <p class="text-muted small mb-1">Status</p>
                        <span class="badge bg-{{ $order->fulfillment_status === 'delivered' ? 'success' : 'primary' }}">
                            {{ ucfirst(str_replace('_', ' ', $order->fulfillment_status)) }}
                        </span>
                    </div>
                    <div class="col-md-2 text-end">
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-primary btn-sm">View Details</a>
                    </div>
                </div>
                
                <hr class="my-3">
                
                <div class="d-flex gap-2">
                    @foreach($order->items->take(3) as $item)
                        <img src="{{ $item->product->getPrimaryImage() ? Storage::url($item->product->getPrimaryImage()->image_path) : 'https://via.placeholder.com/60' }}" 
                             alt="{{ $item->product_name }}" 
                             class="rounded" 
                             style="width: 60px; height: 60px; object-fit: cover;">
                    @endforeach
                    @if($order->items->count() > 3)
                        <div class="d-flex align-items-center justify-content-center bg-light rounded" style="width: 60px; height: 60px;">
                            <span class="text-muted">+{{ $order->items->count() - 3 }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-5">
            <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
            <h4>No orders yet</h4>
            <p class="text-muted">Start shopping to see your orders here!</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary">Shop Now</a>
        </div>
    @endforelse

    <div class="mt-4">
        {{ $orders->links() }}
    </div>
</div>
@endsection
