<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class PropertyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {


        return [
            'id' => $this->id,
            'address' => $this->address,
            'city' => [
                'title_en' => $this->city->title_en,
                'title_ar' => $this->city->title_ar,
            ],
            'area' => [
                'title_en' => $this->area->title_en,
                'title_ar' => $this->area->title_ar,
            ],
            'views_count' => $this->views_count,
            'size' => $this->size,
            'type' => $this->type,
            'num_bedrooms' => $this->num_bedrooms,
            'num_bathrooms' => $this->num_bathrooms,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,


            'user' => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'image' => $this->user->image ? url($this->user->image) : null,
                'phone' => $this->user->phone,
            ],

            'category' => [
                'id' => $this->category->id,
                'title_en' => $this->category->title_en,
                'title_ar' => $this->category->title_ar
            ],
            'media' => PropertyMediaResource::collection($this->whenLoaded('media')),


            'description' => $this->description,

            'features' => FeatureResource::collection($this->whenLoaded('features')),




            'status' => [
                'id' => $this->user_id == auth()->guard('sanctum')->id() ? $this->status->id : null,
                'title_en' =>  $this->user_id == auth()->guard('sanctum')->id() ? $this->status->title_en : null,
                'title_ar' =>  $this->user_id == auth()->guard('sanctum')->id() ? $this->status->title_ar : null,
            ],
            'cancel_reason'=>$this->cancel_reason,

        ];



}

}

/*'status' => [
                'id' => $this->status->id,
                'title_en' => $this->status->title_en,
                'title_ar' => $this->status->title_ar,
            ],*/
