<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ReturnRequest;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with(['items.product'])
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load(['items.product.images', 'items.variant', 'returns']);

        return view('orders.show', compact('order'));
    }

    public function invoice(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        return view('orders.invoice', compact('order'));
    }

    public function cancel(Request $request, Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if (!$order->canBeCancelled()) {
            return back()->with('error', 'This order cannot be cancelled.');
        }

        $order->update([
            'fulfillment_status' => 'cancelled',
            'cancelled_at' => now(),
            'cancellation_reason' => $request->reason,
        ]);

        // Restore stock
        foreach ($order->items as $item) {
            $item->variant->adjustStock(
                $item->quantity,
                'return',
                auth()->id(),
                "Order #{$order->order_number} cancelled"
            );
        }

        return back()->with('success', 'Order cancelled successfully.');
    }

    public function return(Request $request, Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if (!$order->canBeReturned()) {
            return back()->with('error', 'This order cannot be returned.');
        }

        $request->validate([
            'order_item_id' => 'required|exists:order_items,id',
            'reason' => 'required|in:defective,wrong_size,wrong_item,not_as_described,changed_mind,other',
            'description' => 'nullable|string',
        ]);

        ReturnRequest::create([
            'return_number' => ReturnRequest::generateReturnNumber(),
            'order_id' => $order->id,
            'order_item_id' => $request->order_item_id,
            'user_id' => auth()->id(),
            'type' => 'return',
            'reason' => $request->reason,
            'description' => $request->description,
            'status' => 'requested',
        ]);

        return back()->with('success', 'Return request submitted successfully.');
    }

    public function exchange(Request $request, Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if (!$order->canBeReturned()) {
            return back()->with('error', 'This order cannot be exchanged.');
        }

        $request->validate([
            'order_item_id' => 'required|exists:order_items,id',
            'reason' => 'required|in:defective,wrong_size,wrong_item,not_as_described,other',
            'description' => 'nullable|string',
        ]);

        ReturnRequest::create([
            'return_number' => ReturnRequest::generateReturnNumber(),
            'order_id' => $order->id,
            'order_item_id' => $request->order_item_id,
            'user_id' => auth()->id(),
            'type' => 'exchange',
            'reason' => $request->reason,
            'description' => $request->description,
            'status' => 'requested',
        ]);

        return back()->with('success', 'Exchange request submitted successfully.');
    }
}
