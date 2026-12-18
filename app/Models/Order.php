<?php

namespace App\Models;

use App\Policies\OrderPolicy;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'address_id', 'coupon_id', 'coupon_code', 'subtotal', 'discount_amount', 'total', 'status'])]
#[UsePolicy(OrderPolicy::class)]
class Order extends Model
{
    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_products');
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

    public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }
}
