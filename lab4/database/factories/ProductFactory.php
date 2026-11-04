<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Product> */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    private const TITLES = [
        'Сучасний роман',
        'Практичний довідник',
        'Історичне дослідження',
        'Навчальний посібник',
    ];

    private const AUTHORS = ['Олена Коваль', 'Андрій Мельник', 'Марія Левченко'];

    public function definition(): array
    {
        $title = $this->faker->randomElement(self::TITLES);
        $author = $this->faker->randomElement(self::AUTHORS);

        return [
            'category_id' => Category::factory(),
            'slug' => Str::slug($title.' '.$author, '-', 'uk')
                .'-'.$this->faker->unique()->numberBetween(100, 999),
            'title' => $title,
            'operation' => Product::OPERATIONS[0],
            'price' => $this->faker->numberBetween(120, 950),
            'currency' => '₴',
            'short_description' => $this->faker->realText(120),
            'description' => $this->faker->realText(500),
            'image' => 'images/catalog-atlas.png',
            'contact_name' => $this->faker->name(),
            'contact_phone' => $this->faker->phoneNumber(),
            'contact_email' => $this->faker->safeEmail(),
            'status' => $this->faker->randomElement(['В наявності', 'Резерв']),
            'published_at' => $this->faker->dateTimeBetween('2025-01-01', '2025-12-31')->format('Y-m-d'),
            'attributes' => [
                'Автор' => $author,
                'Мова' => $this->faker->randomElement(['Українська', 'Англійська']),
                'Стан' => $this->faker->randomElement(['Нова', 'Дуже добрий', 'Добрий']),
            ],
        ];
    }
}
