<?php

namespace App\Services;

use App\Models\Product;

class ProductService
{
    public function create(array $data): Product
    {
        $defaults = [
            'operation' => Product::OPERATIONS[0],
            'currency' => '₴',
            'image' => 'images/catalog-atlas.png',
            'status' => 'В наявності',
            'published_at' => now()->toDateString(),
            'attributes' => [],
            'short_description' => '',
            'description' => '',
            'contact_name' => '',
            'contact_phone' => '',
            'contact_email' => '',
        ];

        $product = Product::query()->create($data + $defaults);

        return $product->load('category');
    }

    public function update(Product $product, array $data): Product
    {
        $product->update($data);

        return $product->load('category');
    }

    public function delete(Product $product): void
    {
        $product->delete();
    }
}
