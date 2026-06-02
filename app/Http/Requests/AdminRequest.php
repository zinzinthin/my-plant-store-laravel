<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class AdminRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'password' => ['required', 'string', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
            'phone' => 'required|string',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string',
            'profile' => 'nullable',
        ];

        if ($this->hasFile('profile')) {
            $rules['profile'] = 'nullable|file|mimes:webp,jpg,jpeg,png|max:2048';
        } else {
            $rules['profile'] = 'nullable|string';
        }

        return $rules;
    }
}
