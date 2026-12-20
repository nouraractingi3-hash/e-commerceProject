<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['code', 'value', 'discount', 'is_active', 'starts_at', 'expires_at'])]
class Coupon extends Model
{
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
