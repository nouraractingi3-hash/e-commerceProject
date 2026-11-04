<?php

namespace Database\Seeders;

use App\Models\Review;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $reviews = [
            ['product_id' => 1, 'user_id' => 1, 'rating' => 5, 'comment' => 'Excellent product!' , 'title' => 'Great!'],
            ['product_id' => 2, 'user_id' => 2, 'rating' => 4, 'comment' => 'Very good quality.', 'title' => 'Good'],
            ['product_id' => 3, 'user_id' => 3, 'rating' => 3, 'comment' => 'Average experience.', 'title' => 'Average'],
            ['product_id' => 1, 'user_id' => 1, 'rating' => 2, 'comment' => 'Not satisfied with the product.', 'title' => 'Disappointing'],
        ];

        foreach ($reviews as $review) {
            Review::create([
                'product_id' => $review['product_id'],
                'user_id' => $review['user_id'],
                'rating' => $review['rating'],
                'comment' => $review['comment'],
                'title' => $review['title'],
            ]);
        }
    }
}
