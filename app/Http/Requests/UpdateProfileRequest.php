<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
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
                'nullable',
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
            'gender' => 'required|in:male,female',
            'birthday' => 'required',
            'image' => 'nullable|mimes:jpeg,jpg,png,gif,svg|max:2048',

        ];
    }
}
