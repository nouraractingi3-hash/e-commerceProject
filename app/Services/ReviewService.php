<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class ReviewService
{
    public function getReviewProduct(Product $product)
    {
        return $product->reviews()
            ->latest()
            ->with('user')
            ->paginate(5);
    }

    public function getReviewOrder(Order $order)
    {
        return $order->reviews()
            ->latest()
            ->with('user')
            ->paginate(5);
    }

    public function store(Product|Order $reviewable, array $data): Review
    {
        // if ($reviewable->reviews()->where('user_id', Auth::id())->exists()) {
        //     throw ValidationException::withMessages([
        //         'review' => 'You already reviewed this.',
        //     ]);
        // }
        // (new Product())->getMorphClass();

        return $reviewable->reviews()->create([
            'user_id' => Auth::id(),
            'rating'  => $data['rating'],
            'title'   => $data['title'],
            'comment' => $data['comment'],
        ])->load(['user', 'reviewable']);
    }

    public function update(Review $review, array $data): Review
    {
        $review->update($data);
        return $review;
    }

    public function destroy(Review $review)
    {
        $review->delete();
    }
}
