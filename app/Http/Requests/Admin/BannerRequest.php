<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BannerRequest extends FormRequest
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
            'title_en'=>'required',
            'title_ar'=>'required',
            'description_en'=>'nullable',
            'description_en'=>'nullable',
            'attachment'=>'required|mimes:png,jpg,jpeg,svg',
            'user_id'=>'required',
            'expire_date'=>'required',
            'is_active'=>'nullable'
        ];
    }
}
