<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => [
            'required',
            'string',
            'email',
            'max:255',
            Rule::unique('users')->ignore(auth()->user()),
            ],
            'phone' => [
            'required',
            'string',
            'min:10',
            'max:10',
            Rule::unique('users')->ignore(auth()->user()),
            ],
           
            'image' => 'nullable|mimes:jpeg,jpg,png,gif,svg|max:2048',

        ];
    }
}
