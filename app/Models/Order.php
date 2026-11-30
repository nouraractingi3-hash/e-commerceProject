<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'address_id', 'coupon_id', 'coupon_code', 'subtotal', 'discount_amount', 'total', 'status'])]
class Order extends Model
{
    public function orderProducts()
    {
        return $this->belongsToMany(OrderProduct::class, 'order_products');
    }

    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
