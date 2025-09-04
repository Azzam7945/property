<?php
namespace App\Http\Controllers\Admin;
use App\Models\Banner;
use Illuminate\Http\Request;
use App\Services\BannerService;
use App\Http\Controllers\Controller;
use App\Models\Wallet;
class BannerController extends BaseController
{
    public function __construct()
    {
        $modelName = 'Banner';
        $redirectRoute = 'banner.index';
        $viewPath = 'admin.banners.';
        $this->service = new BannerService($modelName, $redirectRoute, $viewPath);
    }
    public function accept(Request $request){
        $banner = Banner::find($request['id']);

        $wallet = Wallet::where('user_id',$banner->user_id)->first();
        $amount = $wallet->balance;
        if($amount < 100){
            toastr()->error('Insufficient funds');
            return back();
        }
        $wallet->balance -= 100;
        $wallet->save();
        $banner->is_active = !$banner->is_active;
        $banner->save();
    }
}
