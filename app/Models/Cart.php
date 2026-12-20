<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'total_price'])]
class Cart extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cartProduct()
    {
        return $this->belongsToMany(CartProduct::class, 'cart_products');
    }
}
