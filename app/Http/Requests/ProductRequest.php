<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $productId = null;
        $routeProduct = $this->route('product');
        if ($routeProduct) {
            $productId = is_object($routeProduct) ? $routeProduct->id : $routeProduct;
        }

        return [
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'slug')->ignore($productId),
            ],
            'name' => [
                'required',
                'array',
            ],
            'name.en' => [
                'required',
                'string',
            ],
            'name.my' => [
                'nullable',
                'string',
            ],
            'price' => [
                'required',
                'numeric',
                'min:0',
            ],
            'description' => [
                'nullable',
                'array',
            ],
            'detail' => [
                'nullable',
                'array',
            ],
            'in_stock' => [
                'required',
                'integer',
                'min:0',
            ],
            'pre_order' => ['nullable', 'boolean'],
            'trending_now' => ['nullable', 'boolean'],
            'status' => ['nullable', 'boolean'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'type_id' => ['required', 'integer', 'exists:types,id'],
            'lifespan_id' => ['required', 'integer', 'exists:lifespans,id'],
            'size_id' => ['required', 'integer', 'exists:sizes,id'],
            'collection_id' => ['nullable', 'integer', 'exists:collections,id'],
            'discount_id' => ['nullable', 'integer', 'exists:discounts,id'],
            'tags' => ['sometimes', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ];
    }
}
