<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'description',
        'type',
        'value',
        'min_purchase_amount',
        'max_discount_amount',
        'usage_limit',
        'usage_limit_per_user',
        'total_used',
        'starts_at',
        'expires_at',
        'is_active',
        'applicable_brands',
        'applicable_collections',
        'excluded_brands',
        'excluded_collections',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'min_purchase_amount' => 'decimal:2',
        'max_discount_amount' => 'decimal:2',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
        'applicable_brands' => 'array',
        'applicable_collections' => 'array',
        'excluded_brands' => 'array',
        'excluded_collections' => 'array',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'coupon_user')
            ->withPivot('usage_count', 'last_used_at')
            ->withTimestamps();
    }

    public function isValid(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->starts_at && now()->lt($this->starts_at)) {
            return false;
        }

        if ($this->expires_at && now()->gt($this->expires_at)) {
            return false;
        }

        if ($this->usage_limit && $this->total_used >= $this->usage_limit) {
            return false;
        }

        return true;
    }

    public function canBeUsedByUser(?int $userId): bool
    {
        if (!$userId || !$this->usage_limit_per_user) {
            return true;
        }

        $userUsage = $this->users()
            ->where('user_id', $userId)
            ->first();

        if (!$userUsage) {
            return true;
        }

        return $userUsage->pivot->usage_count < $this->usage_limit_per_user;
    }

    public function calculateDiscount(float $subtotal): float
    {
        if ($this->min_purchase_amount && $subtotal < $this->min_purchase_amount) {
            return 0;
        }

        $discount = $this->type === 'percentage'
            ? ($subtotal * $this->value / 100)
            : $this->value;

        if ($this->max_discount_amount) {
            $discount = min($discount, $this->max_discount_amount);
        }

        return round($discount, 2);
    }
}
