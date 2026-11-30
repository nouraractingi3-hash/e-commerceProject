<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ReviewService
{
    public function index(User $user)
    {
        return $user->reviews()
            ->with('product.category')
            ->latest()
            ->paginate(5);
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
