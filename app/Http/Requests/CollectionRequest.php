<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CollectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cover' => [
                'nullable',
                'sometimes',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:2048',
            ],
            'name' => [
                'required',
                'array',
            ],
            'name.en' => [
                'required',
                'string',
                Rule::unique('collections', 'name->en')
                    ->ignore($this->route('collection')),
            ],
            'name.my' => [
                'required',
                'string',
                Rule::unique('collections', 'name->my')
                    ->ignore($this->route('collection')),
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'status' => [
                'nullable',
                'boolean',
            ],
            'show_at_plant' => [
                'nullable',
                'boolean',
            ],
            'show_at_blog' => [
                'nullable',
                'boolean',
            ],
            'label_id' => [
                'nullable',
                'integer',
                'exists:labels,id',
            ],
        ];
    }
}
