<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\AreaResource;
use App\Http\Resources\V1\CityResource;
use App\Models\Area;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class RegionController extends Controller
{
    public function cities(){
            $cities = City::where('is_active',true)->get();
            return $this->successResponse(__('data_reterived_successfully'),['cities'=>CityResource::collection($cities)]);

    }
    public function areas(Request $request){
        $cityId = $request->input('city_id');
        $areas = Area::where('is_active',true)->where('city_id',$cityId)->get();
        return $this->successResponse(__('data_reterived_successfully'),
        ['areas'=>AreaResource::collection($areas)]);




    }
}
