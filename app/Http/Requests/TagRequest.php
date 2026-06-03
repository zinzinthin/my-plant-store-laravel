<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TagRequest extends FormRequest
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
                Rule::unique('tags', 'name->en')
                    ->ignore($this->route('tag')),
            ],
            'name.my' => [
                'required',
                'string',
                Rule::unique('tags', 'name->my')
                    ->ignore($this->route('tag')),
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'status' => [
                'nullable',
                'boolean',
            ],
        ];
    }
}
