<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\PropertyListResource;
use App\Models\Property;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function addOrRemove(Request $request)
    {
        $user = auth()->user();
        $propertyId = $request->input('property_id');
        $property = Property::find($propertyId);
        if (!$property) {
            return $this->errorResponse(__('not_found'));
        }
        if ($user->wishlist()->where('property_id', $propertyId)->exists()) {
            $user->wishlist()->detach($propertyId);
            return $this->successResponse('property removed from wishlist.', ['is_favorite' => false]);
        } else {
            $user->wishlist()->attach($propertyId);
            return $this->successResponse('property added to wishlist.', ['is_favorite' => true]);
        }

    }

    public function getWishlist(){
        $user = auth()->user();
        $wishlist = $user->wishlist()->get();
        // $wishlists= WishList::where('user_id',$user->id)->get();
        // $items = [];
        // foreach($wishlists as $item){
        //     $property = Property::where('id',$item->property_id)->first();
        //     $items[] = $property;
        // }

       return $this->successResponse('success',['property'=>PropertyListResource::collection($wishlist)]);
    }
}



