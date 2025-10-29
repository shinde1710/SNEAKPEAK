<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index');
    }

    public function sales(Request $request)
    {
        $startDate = $request->get('start_date', now()->subDays(30));
        $endDate = $request->get('end_date', now());

        $salesData = Order::where('payment_status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as orders'),
                DB::raw('SUM(total) as revenue'),
                DB::raw('SUM(tax) as tax'),
                DB::raw('AVG(total) as avg_order_value')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $totalRevenue = $salesData->sum('revenue');
        $totalOrders = $salesData->sum('orders');

        return view('admin.reports.sales', compact('salesData', 'totalRevenue', 'totalOrders', 'startDate', 'endDate'));
    }

    public function products()
    {
        $topProducts = Product::withCount(['orderItems' => function ($q) {
                $q->whereHas('order', function ($q) {
                    $q->where('payment_status', 'completed');
                });
            }])
            ->withSum(['orderItems' => function ($q) {
                $q->whereHas('order', function ($q) {
                    $q->where('payment_status', 'completed');
                });
            }], 'total')
            ->orderBy('order_items_count', 'desc')
            ->take(50)
            ->get();

        return view('admin.reports.products', compact('topProducts'));
    }

    public function inventory()
    {
        $lowStockProducts = Product::whereHas('variants', function ($q) {
                $q->whereRaw('stock_quantity <= low_stock_threshold')
                  ->where('stock_quantity', '>', 0);
            })
            ->with(['variants' => function ($q) {
                $q->whereRaw('stock_quantity <= low_stock_threshold');
            }])
            ->get();

        $outOfStockProducts = Product::whereHas('variants', function ($q) {
                $q->where('stock_quantity', 0);
            })
            ->with(['variants' => function ($q) {
                $q->where('stock_quantity', 0);
            }])
            ->get();

        return view('admin.reports.inventory', compact('lowStockProducts', 'outOfStockProducts'));
    }

    public function export(Request $request)
    {
        // Implement CSV export
        return response()->download(storage_path('app/reports/sales.csv'));
    }
}
