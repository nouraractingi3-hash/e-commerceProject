<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            ['name' => 'Product 1', 'description' => 'Description 1', 'quantity' => 10, 'category_id' => 1, 'image_path' => 'C:\Users\LOQ\Pictures\Saved Pictures\photos\beauty.webp'],
            ['name' => 'Product 2', 'description' => 'Description 2', 'quantity' => 5, 'category_id' => 2, 'image_path' => 'C:\Users\LOQ\Pictures\Saved Pictures\photos\makeup.webp'],
            ['name' => 'Product 3', 'description' => 'Description 3', 'quantity' => 20, 'category_id' => 3, 'image_path' => 'C:\Users\LOQ\Pictures\Saved Pictures\photos\ordinary.webp'],
            ['name' => 'Product 4', 'description' => 'Description 4', 'quantity' => 15, 'category_id' => 4, 'image_path' => 'C:\Users\LOQ\Pictures\Saved Pictures\photos\ordinary.webp'],
        ];

        foreach ($products as $product) {
            Product::create([
                'name' => $product['name'],
                'description' => $product['description'],
                'quantity' => $product['quantity'],
                'category_id' => $product['category_id'],
                'image_path' => $product['image_path'],
            ]);
        }
    }
}
