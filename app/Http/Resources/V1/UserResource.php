<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $broker = [];
        if($this->role == 'broker'){
            $broker = [
                'trade_name'=>$this->trade_name,
                'address'=>$this->address
            ];
        }
        $user = [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email ?? null,
            'phone' => $this->phone,
            'is_active' => $this->is_active,
            'image' =>$this->image?  url($this->image) : null,
            'has_notification'=>$this->device_token ? true : false,
            'role'=>$this->role
        ];
        $result = array_merge($user,$broker);
        return $result;
    }
}
