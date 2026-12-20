<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Appends;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Override;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

#[Fillable(['name', 'description', 'quantity', 'category_id', 'price_now'])]
#[Appends(['thumbnail_url'])]

class Product extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_products');
    }

    public function cart()
    {
        return $this->belongsToMany(Cart::class, 'cart_products');
    }

    public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('thumbnail')
            ->singleFile();
        $this->addMediaCollection('gallery');
    }
//  laravel 8
    // public function getThumbnailUrlAttribute(): string
    // {
    //     return $this->getFirstMediaUrl('thumbnail');
    // }

    protected function thumbnailUrl(): Attribute
    {
        return Attribute::make(
            get: fn () =>  $this->getFirstMediaUrl('thumbnail'),
        );
    }
}   
