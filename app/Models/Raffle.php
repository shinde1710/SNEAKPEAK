<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Raffle extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'name',
        'description',
        'starts_at',
        'ends_at',
        'draw_at',
        'max_entries',
        'winners_count',
        'status',
        'winners',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'draw_at' => 'datetime',
        'winners' => 'array',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function entries()
    {
        return $this->hasMany(RaffleEntry::class);
    }
}
