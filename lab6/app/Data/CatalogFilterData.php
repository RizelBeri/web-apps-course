<?php

namespace App\Data;

final readonly class CatalogFilterData
{
    public function __construct(
        public ?string $q = null,
        public ?string $category = null,
        public ?string $operation = null,
        public string $sort = 'newest',
        public int $page = 1,
        public int $perPage = 9,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            q: self::text($data['q'] ?? null),
            category: self::text($data['category'] ?? null),
            operation: self::text($data['operation'] ?? null),
            sort: self::text($data['sort'] ?? null) ?? 'newest',
            page: (int) ($data['page'] ?? 1),
            perPage: (int) ($data['per_page'] ?? 9),
        );
    }

    private static function text(mixed $value): ?string
    {
        $value = is_string($value) ? trim($value) : null;

        return $value === '' ? null : $value;
    }
}
