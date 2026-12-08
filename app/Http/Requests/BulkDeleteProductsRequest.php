<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BulkDeleteProductsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('delete products') ?? false;
    }

    public function rules(): array
    {
        return [
            'products' => ['required', 'array', 'min:1', 'exists:products,id'],
            'products.*' => ['required', 'integer', 'distinct'],
        ];
    }
}
