<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class ReviewService
{
    public function index(Product $product)
    {
        $reviews = $product->reviews()->get();
        return $reviews;
    }

    public function store(array $data, Product $product)
    {
        return $product->reviews()->create([
            ...$data,
            'user_id' => Auth::id(),
        ])->load('user');
    }

    public function destroy(Review $review)
    {
        $review->delete();
    }
}
