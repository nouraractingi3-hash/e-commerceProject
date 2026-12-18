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
            ['user_id' => 1, 'rating' => 5, 'comment' => 'Excellent product!' , 'title' => 'Great!' , 'reviewable_id' => 1, 'reviewable_type' => 'product'],
            ['user_id' => 2, 'rating' => 4, 'comment' => 'Very good quality.', 'title' => 'Good', 'reviewable_id' => 2, 'reviewable_type' => 'product'],
            ['user_id' => 3, 'rating' => 3, 'comment' => 'Average experience.', 'title' => 'Average', 'reviewable_id' => 3, 'reviewable_type' => 'product'],
            ['user_id' => 1, 'rating' => 2, 'comment' => 'Not satisfied with the product.', 'title' => 'Disappointing', 'reviewable_id' => 1, 'reviewable_type' => 'product'],
        ];

        foreach ($reviews as $review) {
            Review::create([
                'user_id' => $review['user_id'],
                'rating' => $review['rating'],
                'comment' => $review['comment'],
                'title' => $review['title'],
                'reviewable_id' => $review['reviewable_id'],
                'reviewable_type' => $review['reviewable_type'],
            ]);
        }
    }
}
