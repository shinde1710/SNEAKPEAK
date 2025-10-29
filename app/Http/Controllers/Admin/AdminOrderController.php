<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items']);

        if ($request->filled('status')) {
            $query->where('fulfillment_status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $orders = $query->latest()->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product', 'items.variant', 'returns']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'fulfillment_status' => 'required|in:unfulfilled,partially_fulfilled,fulfilled,shipped,delivered,cancelled,returned',
            'tracking_number' => 'nullable|string',
            'courier_name' => 'nullable|string',
        ]);

        $data = ['fulfillment_status' => $request->fulfillment_status];

        if ($request->fulfillment_status === 'shipped') {
            $data['shipped_at'] = now();
            $data['tracking_number'] = $request->tracking_number;
            $data['courier_name'] = $request->courier_name;
        }

        if ($request->fulfillment_status === 'delivered') {
            $data['delivered_at'] = now();
        }

        $order->update($data);

        return back()->with('success', 'Order status updated successfully!');
    }

    public function fulfill(Request $request, Order $order)
    {
        $order->update([
            'fulfillment_status' => 'fulfilled',
        ]);

        return back()->with('success', 'Order fulfilled successfully!');
    }

    public function refund(Request $request, Order $order)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0|max:' . $order->total,
        ]);

        // Process refund through payment gateway
        // Update order payment status

        $order->update([
            'payment_status' => $request->amount >= $order->total ? 'refunded' : 'partially_refunded',
        ]);

        return back()->with('success', 'Refund processed successfully!');
    }
}
