<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductImageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        if ($this->isMethod('post')) {
            return [
                'product_id' => [
                    'required',
                    'integer',
                    'exists:products,id',
                ],
                'image' => [
                    'required',
                    'image',
                    'mimes:jpeg,png,jpg,webp',
                    'max:2048',
                ],
            ];
        }

        return [
            'product_id' => [
                'nullable',
                'integer',
                'exists:products,id',
            ],
            'image' => [
                'nullable',
                'sometimes',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:2048',
            ],
        ];
    }
}
