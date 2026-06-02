<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'array',
            ],

            'name.en' => [
                'required',
                'string',
                Rule::unique('categories', 'name->en')
                    ->ignore($this->route('category')),
            ],

            'name.my' => [
                'required',
                'string',
                Rule::unique('categories', 'name->my')
                    ->ignore($this->route('category')),
            ],

            'logo' => [
                'sometimes',
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp,svg',
                'max:2048',
            ],

            'parent_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
            ],
        ];
    }
}
