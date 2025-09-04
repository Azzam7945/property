<?php

namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class WalletRequest extends FormRequest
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
            'user_id' => 'required|exists:users,id',
            'balance' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'status' => 'required|in:active,closed,frozen',
            'name' => 'nullable|string|max:255',
            'last_payment_date' => 'nullable|date',
            'next_payment_date' => 'nullable|date',
        ];
    }
}
