@extends('layouts.app')

@section('title', 'Admin Dashboard - SneakPeak')

@section('content')
<div class="container-fluid py-4">
    <h2 class="fw-bold mb-4">Admin Dashboard</h2>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Revenue</p>
                            <h3 class="fw-bold mb-0">₹{{ number_format($stats['total_revenue']) }}</h3>
                        </div>
                        <i class="fas fa-rupee-sign fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Orders</p>
                            <h3 class="fw-bold mb-0">{{ $stats['total_orders'] }}</h3>
                            <small class="text-warning">{{ $stats['pending_orders'] }} pending</small>
                        </div>
                        <i class="fas fa-shopping-bag fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Products</p>
                            <h3 class="fw-bold mb-0">{{ $stats['total_products'] }}</h3>
                            <small class="text-danger">{{ $stats['low_stock_products'] }} low stock</small>
                        </div>
                        <i class="fas fa-box fa-2x text-info"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Customers</p>
                            <h3 class="fw-bold mb-0">{{ $stats['total_customers'] }}</h3>
                        </div>
                        <i class="fas fa-users fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Orders -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="fw-bold mb-0">Recent Orders</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentOrders as $order)
                                    <tr>
                                        <td><strong>{{ $order->order_number }}</strong></td>
                                        <td>{{ $order->user->name }}</td>
                                        <td>₹{{ number_format($order->total) }}</td>
                                        <td><span class="badge bg-primary">{{ $order->fulfillment_status }}</span></td>
                                        <td>{{ $order->created_at->format('M d, Y') }}</td>
                                        <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Products -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="fw-bold mb-0">Top Products</h5>
                </div>
                <div class="card-body">
                    @foreach($topProducts as $product)
                        <div class="d-flex align-items-center mb-3">
                            <img src="{{ $product->getPrimaryImage() ? Storage::url($product->getPrimaryImage()->image_path) : 'https://via.placeholder.com/50' }}" 
                                 alt="{{ $product->name }}" 
                                 class="rounded me-3" 
                                 style="width: 50px; height: 50px; object-fit: cover;">
                            <div class="flex-grow-1">
                                <h6 class="mb-0">{{ $product->name }}</h6>
                                <small class="text-muted">{{ $product->order_items_count }} sales</small>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
