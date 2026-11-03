<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Проза', 'Нонфікшн', 'Навчальна', 'Фентезі'] as $name) {
            $slug = Str::slug($name, '-', 'uk');

            if (! Category::query()->where('slug', $slug)->exists()) {
                Category::factory()->create(['name' => $name, 'slug' => $slug]);
            }
        }
    }
}
