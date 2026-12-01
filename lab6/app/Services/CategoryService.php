<?php

namespace App\Services;

use App\Exceptions\CategoryNotEmpty;
use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

class CategoryService
{
    public function all(): Collection
    {
        return Category::query()->orderBy('name')->get();
    }

    public function create(array $data): Category
    {
        return Category::query()->create($data);
    }

    public function update(Category $category, array $data): Category
    {
        $category->update($data);

        return $category;
    }

    public function delete(Category $category): void
    {
        if ($category->products()->exists()) {
            throw new CategoryNotEmpty();
        }

        $category->delete();
    }
}
