<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\FileHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\BannerRequest;
use App\Http\Resources\V1\BannerResource;
use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function store(Request $request){

        $request=$request->validated();

   }

   public function banners(){
    $banners= Banner::all();
    return $this->successResponse(__('data_reterived_successfully'),
    ['banners'=>BannerResource::collection($banners)]);
   }
   /* public function addBanner(BannerRequest $request )

    {

       // dd($request->all());
        $data = $request->validated();
        if($request->has('attachment')){
            $data['attachment'] = FileHelper::upload('banners',$request->file('attachment'));
        }
        $banner= Banner::create($data);
        return $this->successResponse('success');

    }*/

    public function addBanner(BannerRequest $request)
{


    $user= auth()->user();
    if($user->wallet->balance < 100){


        return $this->errorResponse('You must have at least 100 in your wallet.');
    }
    $data = $request->validated();

    if ($request->has('attachment')) {
        $data['attachment'] = FileHelper::upload('banners', $request->file('attachment'));
    }

    $banner = Banner::create([
        'title_en' => $data['title_en'],
        'title_ar'=>$data['title_ar'],
        'description_en'=>$data['description_en'],
        'description_ar'=> $data['description_ar'],
        'attachment' => isset($data['attachment']) ? FileHelper::upload('banners', $request->file('attachment')) : null,
        'user_id'=>auth()->id(),
    ]);

    return $this->successResponse('Banner added successfully.', ['banner' => new BannerResource($banner)]);
}

   }

