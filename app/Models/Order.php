<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'customer_id', 'name', 'phone', 'email', 'address', 'city', 'post_code', 'note',
        'subtotal', 'discount', 'shipping_cost', 'total',
        'payment_method', 'payment_status', 'status', 'transaction_id',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}