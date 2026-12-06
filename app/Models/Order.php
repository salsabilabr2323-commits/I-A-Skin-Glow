<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'customer_name',
        'phone',
        'address',
        'subtotal',
        'product_discount_total',
        'cart_discount_total',
        'grand_total',
        'status',
        'stock_restored_at',

        // Midtrans payment
        'payment_method',
        'payment_status',
        'payment_reference',
        'snap_token',
        'paid_at',
        'payment_expired_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'product_discount_total' => 'decimal:2',
            'cart_discount_total' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'paid_at' => 'datetime',
            'payment_expired_at' => 'datetime',
            'stock_restored_at' => 'datetime',
        ];
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
