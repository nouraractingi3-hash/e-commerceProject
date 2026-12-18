<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Electronics', 'description' => 'Devices and gadgets'],
            ['name' => 'Home Appliances', 'description' => 'Appliances for home use'],
            ['name' => 'Clothing', 'description' => 'Apparel and accessories'],
            ['name' => 'Books', 'description' => 'Literature and educational materials'],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'description' => $category['description'],
                // 'cv' => $category['cv'],
                // 'github_url' => $category['github_url'],
            ]);
        }
    }
}
