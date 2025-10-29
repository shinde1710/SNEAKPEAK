<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'coupon_id',
        'subtotal',
        'discount',
        'tax',
        'shipping',
        'total',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
        'shipping' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    public function calculateTotals()
    {
        $subtotal = $this->items->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        $discount = 0;
        if ($this->coupon && $this->coupon->isValid()) {
            $discount = $this->coupon->calculateDiscount($subtotal);
        }

        $taxRate = config('sneakpeak.tax.enabled') 
            ? config('sneakpeak.tax.gst_percentage') / 100 
            : 0;
        
        $tax = ($subtotal - $discount) * $taxRate;

        $shipping = $this->calculateShipping($subtotal);

        $total = $subtotal - $discount + $tax + $shipping;

        $this->update([
            'subtotal' => $subtotal,
            'discount' => $discount,
            'tax' => $tax,
            'shipping' => $shipping,
            'total' => $total,
        ]);
    }

    private function calculateShipping(float $subtotal): float
    {
        $freeShippingThreshold = config('sneakpeak.shipping.free_shipping_threshold');
        
        if ($subtotal >= $freeShippingThreshold) {
            return 0;
        }

        return config('sneakpeak.shipping.default_charge');
    }

    public function getItemCount(): int
    {
        return $this->items->sum('quantity');
    }
}
