<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Http\Requests\StoreReviewRequest;
use App\Http\Requests\UpdateReviewRequest;
use App\Http\Resources\ReviewResource;
use App\Models\Order;
use App\Models\Product;
use App\Services\ReviewService;
use Illuminate\Support\Facades\Gate;

class ReviewController extends Controller
{
    public function __construct(protected ReviewService $reviewService) {}
    /**
     * Display a listing of the resource.
     */
    public function indexProduct(Product $product)
    {
        $reviews = $this->reviewService->getReviewProduct($product);
        return response()->json([
            'message' => 'Reviews retrieved successfully',
            'reviews' => ReviewResource::collection($reviews),
        ]);
    }

    public function indexOrder(Order $order)
    {
        $reviews = $this->reviewService->getReviewOrder($order);
        return response()->json([
            'message' => 'Reviews retrieved successfully',
            'reviews' => ReviewResource::collection($reviews),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */

    public function storeForProduct(StoreReviewRequest $request, Product $product)
    {
        $review = $this->reviewService->store($product, $request->validated());
        return response()->json([
            'message' => 'Review created successfully',
            'review' => new ReviewResource($review),
        ], 201);
    }

    public function storeForOrder(Order $order, StoreReviewRequest $request)
    {
        $review = $this->reviewService->store($order, $request->validated());

        return response()->json([
            'message' => 'Review created successfully',
            'review' => new ReviewResource($review),
        ], 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateReviewRequest $request, Review $review)
    {
        // Gate::authorize('update', $review);

        $Review = $this->reviewService->update($review, $request->validated());

        return response()->json([
            'message' => 'Review updated successfully',
            'review' => new ReviewResource($Review),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Review $review)
    {
        Gate::authorize('delete', $review);

        $this->reviewService->destroy($review);

        return response()->json([
            'message' => 'Review deleted successfully',
        ]);
    }
}
