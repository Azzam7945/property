<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\FeatureResource;
use App\Models\Feature;
use Illuminate\Http\Request;

class FeatureController extends Controller
{
    public function all(){

$features = Feature::all();

return $this->successResponse(__('data_reterived_successfully'),
['features'=>FeatureResource::collection($features)]);

    }


    
}
