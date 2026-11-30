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
            // 1 - Electronics
            ['name' => 'Samsung Galaxy S24', 'description' => '6.2-inch AMOLED display, 256GB storage, 50MP triple camera.', 'quantity' => 25, 'price_now' => 799, 'category_id' => 1, 'image' => 'products/galaxy-s24.jpg'],
            ['name' => 'Sony WH-1000XM5', 'description' => 'Wireless noise-cancelling headphones with up to 30 hours of battery life.', 'quantity' => 40, 'price_now' => 349, 'category_id' => 1, 'image' => 'products/sony-xm5.jpg'],
            ['name' => 'Anker Power Bank 20000mAh', 'description' => 'High-capacity portable charger with 22.5W fast charging and dual USB ports.', 'quantity' => 120, 'price_now' => 39, 'category_id' => 1, 'image' => 'products/anker-powerbank.jpg'],

            // 2 - Makeup
            ['name' => 'Maybelline Fit Me Foundation', 'description' => 'Medium-coverage liquid foundation with a natural, matte finish.', 'quantity' => 80, 'price_now' => 12, 'category_id' => 2, 'image' => 'products/fit-me-foundation.jpg'],
            ['name' => 'L\'Oreal Voluminous Mascara', 'description' => 'Volumizing mascara that lengthens and thickens lashes without clumping.', 'quantity' => 100, 'price_now' => 10, 'category_id' => 2, 'image' => 'products/loreal-mascara.jpg'],
            ['name' => 'MAC Matte Lipstick', 'description' => 'Long-lasting matte lipstick with rich, highly pigmented color.', 'quantity' => 0, 'price_now' => 24, 'category_id' => 2, 'image' => 'products/mac-lipstick.jpg'],

            // 3 - Skincare
            ['name' => 'The Ordinary Niacinamide 10%', 'description' => 'Lightweight serum that helps reduce pores and even out skin tone.', 'quantity' => 60, 'price_now' => 11, 'category_id' => 3, 'image' => 'products/ordinary-niacinamide.jpg'],
            ['name' => 'CeraVe Moisturizing Cream', 'description' => 'Rich ceramide-based cream for dry skin, provides 24-hour hydration.', 'quantity' => 75, 'price_now' => 18, 'category_id' => 3, 'image' => 'products/cerave-cream.png'],
            ['name' => 'La Roche-Posay Sunscreen SPF 50', 'description' => 'Lightweight, non-greasy facial sunscreen with broad-spectrum protection.', 'quantity' => 45, 'price_now' => 22, 'category_id' => 3, 'image' => 'products/lrp-sunscreen.jpg'],

            // 4 - Clothing
            ['name' => 'Cotton T-Shirt', 'description' => 'Soft, breathable 100% cotton t-shirt available in multiple colors.', 'quantity' => 200, 'price_now' => 15, 'category_id' => 4, 'image' => 'products/cotton-tshirt.jpg'],
            ['name' => 'baggy Jeans', 'description' => 'Classic baggy jeans with a comfortable stretch.', 'quantity' => 80, 'price_now' => 45, 'category_id' => 4, 'image' => 'products/baggy-jeans.jpg'],
            ['name' => 'Hooded Sweatshirt', 'description' => 'Warm fleece-lined hoodie with a front pocket, perfect for winter.', 'quantity' => 60, 'price_now' => 38, 'category_id' => 4, 'image' => 'products/hoodie.jpg'],
        ];

        foreach ($products as $product) {
            Product::create([
                'name' => $product['name'],
                'description' => $product['description'],
                'quantity' => $product['quantity'],
                'price_now' => $product['price_now'],
                'category_id' => $product['category_id'],
                'image' => $product['image'],
            ]);
        }
    }
}
