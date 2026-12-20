<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReviewRequest;
use App\Models\Order;
use App\Models\Product;
use App\Services\ReviewService;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function __construct(protected ReviewService  $reviewService) {}

    public function createProduct(Product $product)
    {
        return view('reviews.products.create', compact('product'));
    }

    public function createOrder(Order $order)
    {
        return view('reviews.orders.create', compact('order'));
    }

    public function storeProductReview(StoreReviewRequest $request, Product $product)
    {
        $this->reviewService->store($product, $request->validated());

        return redirect()
            ->route('products.show', $product)
            ->with('success', 'Review added successfully');
    }

    public function storeOrderReview(StoreReviewRequest $request, Order $order)
    {
        $this->reviewService->store($order, $request->validated());

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Review added successfully');
    }


    
    public function indexProduct(Product $product)
    {
        $reviews = $this->reviewService->getReviewProduct($product);

        return view('reviews.index', compact('reviews'));
    }

    public function indexOrder(Order $order)
    {
        $reviews = $this->reviewService->getReviewOrder($order);

        return view('reviews.index', compact('reviews'));
    }
}
