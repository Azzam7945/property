<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\CategoryResource;
use App\Models\PropertyCategory;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
  public function all(){
$categories= PropertyCategory::where('is_active',true)->get();
return
$this->successResponse(__('data_reterived_successfully'),
['categories'=>CategoryResource::collection($categories)]);


  }
}
