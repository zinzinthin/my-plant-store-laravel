<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BannerRequest extends FormRequest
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
                'mimes:jpeg,png,jpg,webp,svg',
                'max:2048',
            ],
            'title' => [
                'required',
                'array',
            ],
            'title.en' => [
                'required',
                'string',
            ],
            'title.my' => [
                'required',
                'string',
            ],
            'description' => [
                'nullable',
                'array',
            ],
            'description.en' => [
                'nullable',
                'string',
            ],
            'description.my' => [
                'nullable',
                'string',
            ],
            'status' => [
                'nullable',
                'boolean',
            ],
            'discount_id' => [
                'nullable',
                'integer',
                'exists:discounts,id',
            ],
        ];
    }
}
