<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Services\ProductService;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class ProductController extends Controller implements HasMedia
{
    use InteractsWithMedia;
    public function __construct(protected ProductService $productService) {}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = $this->productService->allProducts();
        return response()->json([
            'message' => 'Products retrieved successfully',
            'Products'    => ProductResource::collection($products),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        $product = $this->productService->createProduct($request->validated());
        return response()->json([
            'message' => 'Product created successfully',
            'Products'    => new ProductResource($product),
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $product->load(['category', 'reviews']);
        return response()->json([
            'message' => 'Product retrieved successfully',
            'Products'    => new ProductResource($product),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        $this->productService->updateProduct($product, $request->validated());
        return response()->json([
            'message' => 'Product updated successfully',
            'Products'    => new ProductResource($product),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $this->productService->deleteProduct($product);
        return response()->json([
            'message' => 'Product deleted successfully',
        ]);
    }
}
