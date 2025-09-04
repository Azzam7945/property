<?php

namespace App\Http\Controllers\Admin;

use App\Models\City;
use App\Models\Property;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PropertyCategory;
use App\Models\Wallet;

use function PHPUnit\Framework\returnSelf;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::with([
            'user',
            'category' => function ($query) {
                $query->withTrashed();
            },
            'city' => function ($query) {
                $query->withTrashed();
            },
            'status'
        ]);
            
        // Apply Filters
        if ($request->filled('city')) {
            $query->where('cities_id', $request->city);
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }
        if ($request->filled('bedrooms')) {
            $query->where('num_bedrooms', $request->bedrooms);
        }
        if ($request->filled('bathrooms')) {
            $query->where('num_bathrooms', $request->bathrooms);
        }
        if ($request->filled('size')) {
            $query->where('size', '>=', $request->size);
        }
        if ($request->filled('status')) {
            $query->where('status_id', $request->status);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
    
        $data = $query->latest()->get();
    
        $cities = City::all();
        $categories = PropertyCategory::all();
    
        return view('admin.properties.index', compact('data', 'cities', 'categories'));
    }
    
    public function updateStatus(Request $request)
    {
        $statusId = $request->input('status_id');
        $propertyId = $request->input('property_id');
        $property = Property::find($propertyId);
        $property->status_id = $statusId;
        if($request->has('reason')){
            $property->cause_reject = $request->input('reason');
        }
        $property->save();

        return response()->json(['message' => 'Status updated successfully']);
    }
    public function show($id)
    {
        $data = Property::with([
            'user',
            'category' => function ($query) {
                $query->withTrashed();
            },
            'city' => function ($query) {
                $query->withTrashed();
            },
            'area' => function ($query) {
                $query->withTrashed();
            },
            'status'
            ,'features',
            'media'
        ])->find($id);
        return view('admin.properties.show', compact('data'));
    }
    public function userProperties($id){
        $data = Property::with([
            'user',
            'category' => function ($query) {
                $query->withTrashed();
            },
            'city' => function ($query) {
                $query->withTrashed();
            },
            'status'
        ])->where('user_id',$id)->get();
        return view('admin.properties.user_properties',compact('data'));
    }
    public function updateActivation(Request $request){

        $id = $request->input('id');
        $property = Property::find($id);
        if($property->status_id == 4){
            $property->status_id = 1;
        }else{
            $property->status_id = 4;

        }
        $property->save();
        return response()->json('success');
        
    }
   
    
}
