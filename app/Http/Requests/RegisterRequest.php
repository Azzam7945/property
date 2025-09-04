<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'nullable|string|email|max:255|unique:users,email',
            'phone' => 'required|string|min:10|max:10|unique:users,phone',
            'password' => 'required|string|min:8|confirmed',
            'device_token' => 'nullable|string',
            'image' => 'nullable|mimes:jpeg,jpg,png,gif,svg|max:2048',
        ];

        if ($this->has('type') && $this->input('type') == 'broker') {
            $rules['trade_name'] = 'required';
            $rules['address'] = 'required';
        }

        return $rules;
    }

}
