<?php

namespace App\Http\Requests\Api;

class UpdateProductRequest extends ProductRequest
{
    public function rules(): array
    {
        return $this->productRules(partial: true, ignore: $this->route('product'));
    }
}
