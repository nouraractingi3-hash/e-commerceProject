<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

#[Fillable(['name', 'description', 'reviewable_id', 'reviewable_type'])]
class Category extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')
            ->singleFile();
    }

    public function getCoverUrlAttribute(): string
    {
        return $this->getFirstMediaUrl('cover');
    }
}
