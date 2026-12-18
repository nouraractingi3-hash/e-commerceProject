<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Arr;

class ProductService
{
    public function allProducts()
    {
        $products = Product::with('category.media', 'reviews.user', 'media')->latest()->paginate(2);
        return $products;
    }

    public function createProduct(array $data)
    {
        $product = Product::create($data);

        if (!empty($data['thumbnail'])) {
            $product->addMedia($data['thumbnail'])->toMediaCollection('thumbnail');
        }
        if (!empty($data['gallery'])) { //question
            foreach ($data['gallery'] as $image) {
                $product->addMedia($image)->toMediaCollection('gallery');
            }
        }
        return $product;
    }

    public function updateProduct(Product $product, array $data)
    {
        $product->update($data);
        if (isset($data['gallery'])) {
            $product->clearMediaCollection('gallery');
            foreach ($data['gallery'] as $image) {
                $product->addMedia($image)
                    ->toMediaCollection('gallery');
            }
        }
        return $product;
    }

    public function deleteProduct(Product $product)
    {
        $product->clearMediaCollection('gallery');
        $product->clearMediaCollection('thumbnail');
        $product->delete();
    }
}
