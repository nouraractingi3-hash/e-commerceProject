<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReviewRequest;
use App\Models\Product;
use App\Services\ReviewService;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function __construct(protected ReviewService  $reviewService) {}

    public function create(Product $product)
    {
        return view('reviews.create', compact('product'));
    }

    public function store(StoreReviewRequest $request, Product $product)
    {
        $this->reviewService->store($request->validated(), $product);

        return redirect()
            ->route('products.show', $product)
            ->with('success', 'Review added successfully');
    }

    public function index(Request $request)
    {
        $reviews = $this->reviewService->index($request->user());

        return view('reviews.index', compact('reviews'));
    }
}
