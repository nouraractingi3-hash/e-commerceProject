<?php

namespace App\Services;

use App\Models\Product;

class ProductService
{
    public function allProducts()
    {
        $products = Product::query()->paginate(5);
        return $products;
    }

    public function createProduct(array $data)
    {
        $product = Product::create($data);
        return $product;
    }

    public function updateProduct(Product $product, array $data)
    {
        $product->update($data);
        return $product;
    }

    public function deleteProduct(Product $product)
    {
        $product->delete();
    }
}
