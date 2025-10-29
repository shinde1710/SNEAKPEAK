<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReturnRequest extends Model
{
    use HasFactory;

    protected $table = 'returns';

    protected $fillable = [
        'return_number',
        'order_id',
        'order_item_id',
        'user_id',
        'type',
        'reason',
        'description',
        'images',
        'status',
        'refund_amount',
        'refund_transaction_id',
        'approved_at',
        'rejected_at',
        'refunded_at',
        'admin_notes',
    ];

    protected $casts = [
        'images' => 'array',
        'refund_amount' => 'decimal:2',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'refunded_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function generateReturnNumber(): string
    {
        return 'RET' . date('Ymd') . strtoupper(substr(uniqid(), -6));
    }
}
