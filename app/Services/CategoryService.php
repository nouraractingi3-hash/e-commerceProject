<?php

namespace App\Services;

use App\Models\Category;

class CategoryService
{
    public function allCategories()
    {
        $categories = Category::latest()->paginate(3);
        return $categories;
    }

    public function createCategory(array $data)
    {
        $category = Category::create($data);
        if (!empty($data['cover'])) {
            $category->addMedia($data['cover'])->toMediaCollection('cover');
        }

        return $category;
    }

    public function updateCategory(Category $category, array $data)
    {
        $category->update($data);
        if (isset($data['cover'])) {
            $category->clearMediaCollection('cover');
            $category->addMedia($data['cover'])->toMediaCollection('cover');
        }
        return $category;
    }

    public function deleteCategory(Category $category)
    {
        $category->clearMediaCollection('cover');
        $category->delete();
    }
}
