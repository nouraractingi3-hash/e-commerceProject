<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProductService
{
    public function allProducts()
    {
        $products = Product::latest()->paginate(5);
        return $products;
    }

    public function createProduct(array $data)
    {
        $image = $data['image']->store('products', 'public'); //folder products , disk public
        $data['image'] = $image;
        $product = Product::create($data);
        return $product;
    }

    public function updateProduct(Product $product, array $data)
    {
        if (isset($data['image'])) {

            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $data['image'] = $data['image']->store('products', 'public');
        }
        $product->update($data);
        return $product;
    }

    public function deleteProduct(Product $product)
    {
        Storage::delete($product->getRawOriginal('image'));
        $product->delete();
    }
}
