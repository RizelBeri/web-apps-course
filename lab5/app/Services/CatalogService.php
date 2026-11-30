<?php

namespace App\Services;

use App\Data\CatalogFilterData;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class CatalogService
{
    public function featured(int $limit = 3): Collection
    {
        return Product::query()
            ->with('category')
            ->orderBy('id')
            ->limit($limit)
            ->get();
    }

    public function paginate(CatalogFilterData $filters): LengthAwarePaginator
    {
        $query = Product::query()->with('category');

        if ($filters->q !== null) {
            $term = addcslashes($filters->q, '\\%_');
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                    ->orWhere('short_description', 'like', "%{$term}%");
            });
        }

        if ($filters->category !== null) {
            $query->whereHas('category', fn ($q) => $q->where('name', $filters->category));
        }

        if ($filters->operation !== null) {
            $query->where('operation', $filters->operation);
        }

        match ($filters->sort) {
            'price_asc' => $query->orderBy('price')->orderBy('id'),
            'price_desc' => $query->orderByDesc('price')->orderByDesc('id'),
            default => $query->orderByDesc('published_at')->orderByDesc('id'),
        };

        return $query
            ->paginate($filters->perPage, ['*'], 'page', $filters->page)
            ->appends(array_filter([
                'q' => $filters->q,
                'category' => $filters->category,
                'operation' => $filters->operation,
                'sort' => $filters->sort,
                'per_page' => $filters->perPage,
            ], fn ($value) => $value !== null));
    }

    public function findBySlug(string $slug): Product
    {
        return Product::query()
            ->with('category')
            ->where('slug', $slug)
            ->firstOrFail();
    }

    public function categories(): Collection
    {
        return Category::query()->withCount('products')->orderBy('name')->get();
    }

    public function count(): int
    {
        return Product::query()->count();
    }
}
