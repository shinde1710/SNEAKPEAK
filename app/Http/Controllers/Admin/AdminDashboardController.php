<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_revenue' => Order::where('payment_status', 'completed')->sum('total'),
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('fulfillment_status', 'unfulfilled')->count(),
            'total_products' => Product::count(),
            'low_stock_products' => Product::whereHas('variants', function ($q) {
                $q->whereRaw('stock_quantity <= low_stock_threshold')
                  ->where('stock_quantity', '>', 0);
            })->count(),
            'total_customers' => User::where('role', 'customer')->count(),
        ];

        $recentOrders = Order::with(['user', 'items'])
            ->latest()
            ->take(10)
            ->get();

        $topProducts = Product::withCount(['orderItems' => function ($q) {
                $q->whereHas('order', function ($q) {
                    $q->where('payment_status', 'completed');
                });
            }])
            ->orderBy('order_items_count', 'desc')
            ->take(5)
            ->get();

        $salesData = Order::where('payment_status', 'completed')
            ->where('created_at', '>=', now()->subDays(30))
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total) as total'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'topProducts', 'salesData'));
    }
}
