<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Faker\Generator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CategorySeeder::class);

        $faker = app(Generator::class);
        $faker->unique(true);
        $faker->seed(2105);

        $categoryIds = Category::query()->orderBy('id')->pluck('id')->all();

        for ($i = 0; $i < 12; $i++) {
            $data = Product::factory()->raw([
                'category_id' => $faker->randomElement($categoryIds),
            ]);

            Product::query()->firstOrCreate(
                ['slug' => $data['slug']],
                Arr::except($data, 'slug'),
            );
        }
    }
}
