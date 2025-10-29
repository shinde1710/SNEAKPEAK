<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = $this->getOrCreateCart();
        $cart->load(['items.product.images', 'items.variant', 'coupon']);

        return view('cart.index', compact('cart'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $variant = ProductVariant::with('product')->findOrFail($request->variant_id);

        if ($variant->stock_quantity < $request->quantity) {
            return back()->with('error', 'Insufficient stock available.');
        }

        $cart = $this->getOrCreateCart();

        $cartItem = $cart->items()->where('variant_id', $variant->id)->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $request->quantity;
            
            if ($variant->stock_quantity < $newQuantity) {
                return back()->with('error', 'Insufficient stock available.');
            }

            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $variant->product_id,
                'variant_id' => $variant->id,
                'quantity' => $request->quantity,
                'price' => $variant->price,
            ]);
        }

        $cart->calculateTotals();

        return back()->with('success', 'Item added to cart!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = $this->getOrCreateCart();
        $cartItem = $cart->items()->findOrFail($id);

        if ($cartItem->variant->stock_quantity < $request->quantity) {
            return back()->with('error', 'Insufficient stock available.');
        }

        $cartItem->update(['quantity' => $request->quantity]);
        $cart->calculateTotals();

        return back()->with('success', 'Cart updated!');
    }

    public function remove($id)
    {
        $cart = $this->getOrCreateCart();
        $cart->items()->findOrFail($id)->delete();
        $cart->calculateTotals();

        return back()->with('success', 'Item removed from cart!');
    }

    public function applyCoupon(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $coupon = Coupon::where('code', $request->code)->first();

        if (!$coupon || !$coupon->isValid()) {
            return back()->with('error', 'Invalid or expired coupon code.');
        }

        if (!$coupon->canBeUsedByUser(auth()->id())) {
            return back()->with('error', 'You have reached the usage limit for this coupon.');
        }

        $cart = $this->getOrCreateCart();
        $cart->update(['coupon_id' => $coupon->id]);
        $cart->calculateTotals();

        return back()->with('success', 'Coupon applied successfully!');
    }

    public function removeCoupon()
    {
        $cart = $this->getOrCreateCart();
        $cart->update(['coupon_id' => null]);
        $cart->calculateTotals();

        return back()->with('success', 'Coupon removed!');
    }

    private function getOrCreateCart()
    {
        if (auth()->check()) {
            return Cart::firstOrCreate(
                ['user_id' => auth()->id()],
                ['session_id' => session()->getId()]
            );
        }

        return Cart::firstOrCreate(
            ['session_id' => session()->getId()],
            ['user_id' => null]
        );
    }
}
