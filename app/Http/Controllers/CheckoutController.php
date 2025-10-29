<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Cart::where('user_id', auth()->id())
            ->with(['items.product', 'items.variant', 'coupon'])
            ->firstOrFail();

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $addresses = Address::where('user_id', auth()->id())->get();
        $defaultAddress = $addresses->where('is_default', true)->first();

        return view('checkout.index', compact('cart', 'addresses', 'defaultAddress'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'shipping_full_name' => 'required|string|max:255',
            'shipping_phone' => 'required|string|max:20',
            'shipping_address_line_1' => 'required|string|max:255',
            'shipping_address_line_2' => 'nullable|string|max:255',
            'shipping_city' => 'required|string|max:100',
            'shipping_state' => 'required|string|max:100',
            'shipping_pincode' => 'required|string|max:10',
            'payment_method' => 'required|in:razorpay,stripe,paypal,cod',
        ]);

        $cart = Cart::where('user_id', auth()->id())
            ->with(['items.variant', 'coupon'])
            ->firstOrFail();

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        // Validate stock availability
        foreach ($cart->items as $item) {
            if ($item->variant->stock_quantity < $item->quantity) {
                return back()->with('error', "Insufficient stock for {$item->product->name}");
            }
        }

        // COD validation
        if ($request->payment_method === 'cod') {
            if (!config('sneakpeak.payment.cod_enabled')) {
                return back()->with('error', 'Cash on Delivery is not available.');
            }
            
            $codMaxAmount = config('sneakpeak.payment.cod_max_amount');
            if ($cart->total > $codMaxAmount) {
                return back()->with('error', "COD is only available for orders up to ₹{$codMaxAmount}");
            }
        }

        DB::beginTransaction();

        try {
            // Create order
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => auth()->id(),
                'coupon_id' => $cart->coupon_id,
                'subtotal' => $cart->subtotal,
                'discount' => $cart->discount,
                'tax' => $cart->tax,
                'shipping' => $cart->shipping,
                'total' => $cart->total,
                'shipping_full_name' => $request->shipping_full_name,
                'shipping_phone' => $request->shipping_phone,
                'shipping_address_line_1' => $request->shipping_address_line_1,
                'shipping_address_line_2' => $request->shipping_address_line_2,
                'shipping_city' => $request->shipping_city,
                'shipping_state' => $request->shipping_state,
                'shipping_pincode' => $request->shipping_pincode,
                'shipping_country' => 'India',
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_method === 'cod' ? 'pending' : 'pending',
                'customer_notes' => $request->customer_notes,
            ]);

            // Create order items and reduce stock
            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'variant_id' => $item->variant_id,
                    'product_name' => $item->product->name,
                    'variant_sku' => $item->variant->sku,
                    'size' => $item->variant->size,
                    'color' => $item->variant->color,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'total' => $item->price * $item->quantity,
                ]);

                // Reduce stock
                $item->variant->adjustStock(
                    -$item->quantity,
                    'sale',
                    auth()->id(),
                    "Order #{$order->order_number}",
                    Order::class,
                    $order->id
                );
            }

            // Update coupon usage
            if ($cart->coupon) {
                $cart->coupon->increment('total_used');
                $cart->coupon->users()->syncWithoutDetaching([
                    auth()->id() => [
                        'usage_count' => DB::raw('usage_count + 1'),
                        'last_used_at' => now(),
                    ]
                ]);
            }

            // Calculate loyalty points
            $pointsEarned = (int) ($order->total * config('sneakpeak.loyalty.points_per_rupee'));
            $order->update(['loyalty_points_earned' => $pointsEarned]);

            // Clear cart
            $cart->items()->delete();
            $cart->delete();

            DB::commit();

            // Handle payment
            if ($request->payment_method === 'cod') {
                return redirect()->route('checkout.success', $order)->with('success', 'Order placed successfully!');
            }

            // Redirect to payment gateway (implement payment gateway integration)
            return $this->initiatePayment($order, $request->payment_method);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to process order. Please try again.');
        }
    }

    public function success(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        // Award loyalty points
        if ($order->payment_status === 'completed' && $order->loyalty_points_earned > 0) {
            auth()->user()->addLoyaltyPoints($order->loyalty_points_earned);
        }

        return view('checkout.success', compact('order'));
    }

    public function failed()
    {
        return view('checkout.failed');
    }

    private function initiatePayment(Order $order, string $gateway)
    {
        // Payment gateway integration will be implemented here
        // For now, redirect to success page
        return redirect()->route('checkout.success', $order);
    }

    // Webhook handlers (to be implemented with actual payment gateway logic)
    public function razorpayWebhook(Request $request)
    {
        // Verify webhook signature and update order
    }

    public function stripeWebhook(Request $request)
    {
        // Verify webhook signature and update order
    }

    public function paypalWebhook(Request $request)
    {
        // Verify webhook signature and update order
    }
}
