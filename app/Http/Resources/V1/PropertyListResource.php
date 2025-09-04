<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class PropertyListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {


        $isFavorite = false;

        if (auth()->guard('sanctum')->check()) {
          $user = auth()->guard('sanctum')->user();
          if ($user->wishlist->contains($this->id)) {
            $isFavorite = true;
          }
        }
        return [
          'id' => $this->id,
        //  'address'=>$this->address,
          'city' => [
            'title_en' => $this->city->title_en,
            'title_ar' => $this->city->title_ar,
        ],
        'area' => [
            'title_en' => $this->area->title_en,
            'title_ar' => $this->area->title_ar,
        ],

          'views_count' => $this->views_count,
          'is_favorite' => $isFavorite,
          'price' => $this->price,
          'type' => $this->type,

          'image' => optional($this->media->first())->file ? url(optional    ($this->media->where('type','image')->first())->file) : null,


          'status' => [
            'id' => $this->user_id == auth()->guard('sanctum')->id() ? $this->status->id : null,
            'title_en' =>  $this->user_id == auth()->guard('sanctum')->id() ? $this->status->title_en : null,
            'title_ar' =>  $this->user_id == auth()->guard('sanctum')->id() ? $this->status->title_ar : null,
        ],


        ];    }
}

/* 'id' => $this->id,
      'title' => $this->title,
      'description' => $this->description,
      'sale_rental' => $this->sale_rental,
      'discount_value' => round($discountValue),
      'views_count' => $this->views_count,
      'is_favorite' => $isFavorite,
      'image' => optional($this->media->where('type', 'image')->first())->file ? url(optional($this->media->where('type','image')->first())->file) : null,
      'status' => [
        'title_en' => $this->status->title_en,
        'title_ar' => $this->status->title_ar */
