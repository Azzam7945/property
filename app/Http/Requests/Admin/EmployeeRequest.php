<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeRequest extends FormRequest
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
            'name' => 'required|string|max:255|unique:users,name',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email'
            ],
            'phone' => [
                'required',
                'numeric',
                'min:10',
                'unique:users,phone'
            ],
            'image' => 'nullable|mimes:jpeg,jpg,png,gif,svg|max:2048',
            'password'=>'required|confirmed',
            'password_confirmation'=>'required'
        ];
        
        
    }
}
