<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CatalogFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', Rule::exists('categories', 'name')],
            'operation' => ['nullable', Rule::in(Product::OPERATIONS)],
            'sort' => ['nullable', Rule::in(['newest', 'price_asc', 'price_desc'])],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', Rule::in([9, 12, 24])],
        ];
    }

    public function messages(): array
    {
        return [
            'q.max' => 'Пошуковий запит має містити не більше 100 символів.',
            'q.string' => 'Пошуковий запит має бути рядком.',
            'category.exists' => 'Обрану категорію не знайдено.',
            'operation.in' => 'Недопустимий спосіб угоди.',
            'sort.in' => 'Недопустиме сортування. Доступні: newest, price_asc, price_desc.',
            'page.integer' => 'Номер сторінки має бути цілим числом.',
            'page.min' => 'Номер сторінки має бути не меншим за 1.',
            'per_page.integer' => 'Кількість на сторінці має бути цілим числом.',
            'per_page.in' => 'Кількість на сторінці може бути 9, 12 або 24.',
        ];
    }
}
