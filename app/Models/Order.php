<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'order_code', 'guest_token',
        'customer_name', 'customer_phone', 'notes',
        'total_price', 'customer_address',
        'province', 'city', 'district', 'village', 'postal_code',
        'courier', 'courier_service', 'shipping_cost', 'status',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function trackings()
    {
        return $this->hasMany(OrderTracking::class)->orderBy('created_at', 'asc');
    }
}