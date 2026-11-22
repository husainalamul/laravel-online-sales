<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'shipping_service_id',
        'recipient_name',
        'recipient_phone',
        'shipping_address',
        'subtotal',
        'shipping_cost',
        'total',
        'status',
        'notes',
    ];

    public const STATUS_LABELS = [
        'pending'   => 'Menunggu Pembayaran',
        'paid'      => 'Sudah Dibayar',
        'shipped'   => 'Dikirim',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst($this->status);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shippingService(): BelongsTo
    {
        return $this->belongsTo(ShippingService::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}