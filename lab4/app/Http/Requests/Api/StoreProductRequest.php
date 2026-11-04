<?php

namespace App\Http\Requests\Api;

class StoreProductRequest extends ProductRequest
{
    public function rules(): array
    {
        return $this->productRules(partial: false);
    }
}
