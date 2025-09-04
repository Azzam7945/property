<?php

namespace App\Http\Controllers\Admin;

use App\Models\Area;
use App\Models\City;
use App\Services\CityService;
use Illuminate\Http\Request;

class CityController extends BaseController
{
   public function __construct()
    {
        $modelName = 'City';
        $redirectRoute = 'city.index';
        $viewPath = 'admin.cities.';
        $this->service = new CityService($modelName, $redirectRoute, $viewPath);
    }
    public function relatedAreas(Request $request){
        $cityId = $request->get('city');
        $data = Area::where('city_id',$cityId)->get();
        return view('admin.cities.related_areas',compact('data'));
        
    }
}
