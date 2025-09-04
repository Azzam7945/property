<?php

namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class PropertyRequest extends FormRequest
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
            'address' => 'required|string|max:255',
        'cities_id' => 'required|integer|exists:cities,id',
        'area_id' => 'required|integer|exists:areas,id',
        'category_id' => 'required|integer|exists:property_categories,id',
        'size' => 'required|integer|min:1',
        'type' => 'required|integer',
        'num_bedrooms' => 'required|integer|min:1',
        'num_bathrooms' => 'required|integer|min:1',
        'description' => 'required|string',
        'price' => 'required|numeric|min:0',
        'files' => 'required',
        'feature_ids'=> 'nullable|array',
        'feature_ids.*'=>'nullable|integer|exists:features,id',
        'latitude' => 'nullable|numeric|between:-90,90',   
            'longitude' => 'nullable|numeric|between:-180,180'

        ];
    }
}
