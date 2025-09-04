<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\User;
use App\Models\Banner;
use App\Models\Property;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Models\PropertyCategory;
use App\Models\UserNotification;
use App\Http\Controllers\Controller;
use App\Http\Resources\V1\UserResource;
use App\Http\Resources\V1\BannerResource;
use App\Http\Resources\V1\CategoryResource;
use App\Http\Resources\V1\NotificationResource;
use App\Http\Resources\V1\PropertyListResource;

class HomeController extends Controller
{

public function index(){
    $banners= Banner::where('is_active',true)->where('expire_date','>=',now()->toDateString())->get();
    $categories= PropertyCategory::where('is_active',true)->get();
    $topViews = Property::orderBy('views_count','DESC')->limit('10')->get();
    $brokers = User::where('role','broker')->get();

    $response = [
    'banners'=>BannerResource::collection($banners),
    'categories'=>CategoryResource::collection($categories),
    'brokers'=>UserResource::collection($brokers),
    'topViews'=>PropertyListResource::collection($topViews)
    ];
    return $this->successResponse('success',$response);
}
public function getNotifications(Request $request)
    {
            $take = $request->take;
            $page = $request->page -1;
            $user = auth()->guard('sanctum')->user();
            if ($user) {
                $notification_ids = UserNotification::where('user_id', $user->id)->pluck('notification_id');
                $count = Notification::where('is_general', 1)->with('userNotifications')->orWhereIn('id', $notification_ids)->count();
            $notifications = Notification::where('is_general', 1)->with('userNotifications')->orWhereIn('id', $notification_ids)->orderBy('id', 'desc')->skip($page * $take)->take($take)->get();
            } else {
                $notifications = Notification::where('is_general', 1)->with('userNotifications')->skip($page * $take)->take($take)->get();
                $count = Notification::where('is_general', 1)->count();
            }

        return $this->successResponse(__('tr.data_retrieved'), [
        'notifications' => NotificationResource::collection($notifications),
        'paginate'=>[
        'current_page'=>(int)$page,
        'per_page'=>(int)$take,
        'total'=>ceil($count/$take)
        ],
        ]);
    }

}
