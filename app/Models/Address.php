<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'street', 'city', 'building_number'])]
class Address extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
