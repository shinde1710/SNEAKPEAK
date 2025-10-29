<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
        'is_blocked',
        'loyalty_points',
        'tier',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_blocked' => 'boolean',
        'loyalty_points' => 'integer',
    ];

    // Relationships
    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function wishlist()
    {
        return $this->belongsToMany(Product::class, 'wishlists')->withTimestamps();
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function coupons()
    {
        return $this->belongsToMany(Coupon::class, 'coupon_user')
            ->withPivot('usage_count', 'last_used_at')
            ->withTimestamps();
    }

    public function tickets()
    {
        return $this->hasMany(SupportTicket::class);
    }

    public function stockAlerts()
    {
        return $this->hasMany(StockAlert::class);
    }

    public function priceAlerts()
    {
        return $this->hasMany(PriceAlert::class);
    }

    // Helper Methods
    public function isAdmin(): bool
    {
        return in_array($this->role, ['super_admin', 'catalogue_manager', 'ops', 'support', 'analyst']);
    }

    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    public function canManageProducts(): bool
    {
        return in_array($this->role, ['super_admin', 'catalogue_manager']);
    }

    public function canManageOrders(): bool
    {
        return in_array($this->role, ['super_admin', 'ops']);
    }

    public function canViewAnalytics(): bool
    {
        return in_array($this->role, ['super_admin', 'analyst']);
    }

    public function addLoyaltyPoints(int $points): void
    {
        $this->increment('loyalty_points', $points);
        $this->updateTier();
    }

    public function deductLoyaltyPoints(int $points): void
    {
        $this->decrement('loyalty_points', $points);
        $this->updateTier();
    }

    private function updateTier(): void
    {
        $points = $this->loyalty_points;
        
        if ($points >= 10000) {
            $this->tier = 'platinum';
        } elseif ($points >= 5000) {
            $this->tier = 'gold';
        } elseif ($points >= 2000) {
            $this->tier = 'silver';
        } else {
            $this->tier = 'bronze';
        }
        
        $this->save();
    }
}
