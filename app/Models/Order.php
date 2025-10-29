<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'coupon_id',
        'subtotal',
        'discount',
        'tax',
        'shipping',
        'total',
        'loyalty_points_earned',
        'loyalty_points_used',
        'shipping_full_name',
        'shipping_phone',
        'shipping_address_line_1',
        'shipping_address_line_2',
        'shipping_city',
        'shipping_state',
        'shipping_pincode',
        'shipping_country',
        'payment_method',
        'payment_status',
        'payment_id',
        'transaction_id',
        'paid_at',
        'fulfillment_status',
        'tracking_number',
        'courier_name',
        'shipped_at',
        'delivered_at',
        'cancelled_at',
        'cancellation_reason',
        'customer_notes',
        'admin_notes',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
        'shipping' => 'decimal:2',
        'total' => 'decimal:2',
        'paid_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'cancelled_at' => 'datetime',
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
        return $this->hasMany(OrderItem::class);
    }

    public function returns()
    {
        return $this->hasMany(ReturnRequest::class);
    }

    public static function generateOrderNumber(): string
    {
        return 'SP' . date('Ymd') . strtoupper(substr(uniqid(), -6));
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->fulfillment_status, ['unfulfilled', 'partially_fulfilled']);
    }

    public function canBeReturned(): bool
    {
        if ($this->fulfillment_status !== 'delivered') {
            return false;
        }

        $returnWindowDays = config('sneakpeak.orders.return_window_days');
        return $this->delivered_at && $this->delivered_at->diffInDays(now()) <= $returnWindowDays;
    }

    public function getShippingAddressAttribute()
    {
        $parts = array_filter([
            $this->shipping_address_line_1,
            $this->shipping_address_line_2,
            $this->shipping_city,
            $this->shipping_state,
            $this->shipping_pincode,
            $this->shipping_country,
        ]);

        return implode(', ', $parts);
    }
}
