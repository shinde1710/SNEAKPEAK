<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'sku',
        'barcode',
        'size',
        'color',
        'price',
        'compare_at_price',
        'stock_quantity',
        'low_stock_threshold',
        'warehouse_location',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'compare_at_price' => 'decimal:2',
        'stock_quantity' => 'integer',
        'low_stock_threshold' => 'integer',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function inventoryLogs()
    {
        return $this->hasMany(InventoryLog::class, 'variant_id');
    }

    public function stockAlerts()
    {
        return $this->hasMany(StockAlert::class, 'variant_id');
    }

    // Helper Methods
    public function isInStock(): bool
    {
        return $this->stock_quantity > 0;
    }

    public function isLowStock(): bool
    {
        return $this->stock_quantity > 0 && $this->stock_quantity <= $this->low_stock_threshold;
    }

    public function adjustStock(int $quantity, string $type, ?int $userId = null, ?string $notes = null, ?string $referenceType = null, ?int $referenceId = null)
    {
        $quantityBefore = $this->stock_quantity;
        $this->stock_quantity += $quantity;
        $this->save();

        // Log the inventory change
        InventoryLog::create([
            'variant_id' => $this->id,
            'user_id' => $userId,
            'type' => $type,
            'quantity_before' => $quantityBefore,
            'quantity_change' => $quantity,
            'quantity_after' => $this->stock_quantity,
            'notes' => $notes,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
        ]);

        // Check if stock is back and notify users
        if ($quantityBefore <= 0 && $this->stock_quantity > 0) {
            $this->notifyStockAlerts();
        }
    }

    private function notifyStockAlerts()
    {
        $alerts = $this->stockAlerts()->where('is_notified', false)->get();
        
        foreach ($alerts as $alert) {
            // Send notification (implement in notification service)
            $alert->update([
                'is_notified' => true,
                'notified_at' => now(),
            ]);
        }
    }
}
