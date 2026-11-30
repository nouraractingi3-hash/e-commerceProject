<?php

namespace App\Services;

use App\Models\Category;

class CategoryService
{
    public function allCategories()
    {
        $categories = Category::latest()->paginate(5);
        return $categories;
    }

    public function createCategory(array $data)
    {
        return Category::create($data);
    }

    public function updateCategory(Category $category, array $data)
    {
        $category->update($data);
        return $category;
    }

    public function deleteCategory(Category $category)
    {
        $category->delete();
    }
}
