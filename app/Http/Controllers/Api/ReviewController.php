<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Http\Requests\StoreReviewRequest;
use App\Http\Resources\ReviewResource;
use App\Models\Product;
use App\Services\ReviewService;
use Illuminate\Support\Facades\Gate;

class ReviewController extends Controller
{
    public function __construct(protected ReviewService $reviewService) {}
    /**
     * Display a listing of the resource.
     */
    public function index(Product $product)
    {
        $reviews = $product->reviews()->paginate(5);
        return response()->json([
            'message' => 'Reviews of this product retrieved successfully',
            'reviews' => ReviewResource::collection($reviews),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(StoreReviewRequest $request, Product $product)
    {
        $review = $this->reviewService->store($request->validated(), $product);
        return response()->json([
            'message' => 'Review created successfully',
            'reviews' => new ReviewResource($review),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Review $review)
    {
        $this->reviewService->destroy($review);

        return response()->json([
            'message' => 'Review deleted successfully',
        ]);
    }
}
