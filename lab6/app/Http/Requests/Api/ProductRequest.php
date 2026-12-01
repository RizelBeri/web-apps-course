<?php

namespace App\Http\Requests\Api;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Правила полів продукту. Для часткового оновлення (PATCH)
     * перевіряються лише передані поля.
     */
    protected function productRules(bool $partial, ?Product $ignore = null): array
    {
        $required = $partial ? ['sometimes', 'required'] : ['required'];
        $optional = ['sometimes', 'required'];


        $slugUnique = Rule::unique('products', 'slug');
        if ($ignore !== null) {
            $slugUnique = $slugUnique->ignore($ignore);
        }

        return [
            'category_id' => [...$required, 'integer', Rule::exists('categories', 'id')],
            'slug' => [...$required, 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slugUnique],
            'title' => [...$required, 'string', 'max:120'],
            'price' => [...$required, 'numeric', 'min:0', 'max:9999999999.99', 'decimal:0,2'],
            'short_description' => [...$optional, 'string', 'max:255'],
            'description' => [...$optional, 'string'],
            'contact_name' => [...$optional, 'string', 'max:255'],
            'contact_phone' => [...$optional, 'string', 'max:255'],
            'contact_email' => [...$optional, 'email', 'max:255'],
            'operation' => ['sometimes', 'required', Rule::in(Product::OPERATIONS)],
            'currency' => ['sometimes', 'required', 'string', 'max:20'],
            'image' => ['sometimes', 'required', 'string', 'max:255'],
            'status' => ['sometimes', 'required', Rule::in(['В наявності', 'Резерв'])],
            'published_at' => ['sometimes', 'required', 'date_format:Y-m-d'],
            'attributes' => [
                'sometimes',
                'array',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if ($value !== [] && array_is_list($value)) {
                        $fail('Характеристики мають бути словником «назва — значення».');
                    }
                },
            ],
            'attributes.*' => ['string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'price.min' => 'Ціна не може бути від’ємною.',
            'price.decimal' => 'Ціна може мати не більше двох знаків після коми.',
            'slug.unique' => 'Такий slug уже зайнято.',
            'slug.regex' => 'Slug має складатися з латинських літер нижнього регістру, цифр і дефісів.',
            'category_id.exists' => 'Категорію не знайдено.',
            'operation.in' => 'Недопустимий спосіб угоди.',
            'status.in' => 'Недопустимий статус.',
        ];
    }
}
