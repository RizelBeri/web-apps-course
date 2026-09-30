<?php

namespace App\Services;

use Faker\Factory;
use Illuminate\Support\Str;

class CatalogService
{
    private ?array $items = null;

    public function featured(int $limit = 3): array
    {
        return array_slice($this->all(), 0, $limit);
    }

    public function all(): array
    {
        return $this->items ??= $this->generate();
    }

    public function findBySlug(string $slug): ?array
    {
        foreach ($this->all() as $item) {
            if ($item['slug'] === $slug) {
                return $item;
            }
        }
        return null;
    }

    private function generate(): array
    {
        $variant = config('catalog.variant');
        $profile = config("catalog.profiles.$variant");

        $faker = Factory::create('uk_UA');
        $faker->seed((int) $profile['seed']);

        $items = [];
        $usedSlugs = [];

        for ($i = 1; $i <= config('catalog.count'); $i++) {
            $title = $faker->randomElement($profile['titles']);
            $category = $faker->randomElement($profile['categories']);

            $attributes = [];
            foreach ($profile['attributes'] as $name => $values) {
                $attributes[$name] = $faker->randomElement($values);
            }

            $items[] = [
                'id' => $i,
                'slug' => $this->uniqueSlug(
                    $title.' '.$category.' '.reset($attributes),
                    $usedSlugs
                ),
                'title' => $title,
                'category' => $category,
                'operation' => $profile['operation'],
                'price' => $faker->numberBetween(...$profile['price']),
                'currency' => $profile['currency'],
                'short_description' => $faker->realText(120),
                'description' => $faker->realText(500),
                'image' => "images/item-$i.svg",
                'contact_name' => $faker->name(),
                'contact_phone' => $faker->phoneNumber(),
                'contact_email' => $faker->safeEmail(),
                'status' => $faker->randomElement(['В наявності', 'Резерв']),
                'published_at' => $faker->dateTimeBetween('2025-01-01', '2025-12-31')->format('Y-m-d'),
                'attributes' => $attributes,
            ];
        }

        return $items;
    }

    private function uniqueSlug(string $base, array &$used): string
    {
        $slug = Str::slug($base, '-', 'uk');
        $candidate = $slug;
        $n = 2;

        while (in_array($candidate, $used, true)) {
            $candidate = $slug.'-'.$n++;
        }

        $used[] = $candidate;
        return $candidate;
    }
}
