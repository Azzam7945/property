<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\FileHelper;
use App\Helpers\FirebaseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NotificationRequest;
use App\Models\Notification;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public static $viewPath = 'admin.notifications.';
    public static $routePath = 'notification.';
    public function index()
    {
        $data = Notification::all();
        return view(self::$viewPath . 'index', compact('data'));
    }
    public function create()
    {
        $users = User::whereNotNull('device_token')->get(['id', 'name']);
        return view(self::$viewPath . 'create', compact('users'));
    }
    public function store(NotificationRequest $request)
    {
        $data = $request->validated();
        if ($request->target == 'all') {
            $result = FirebaseHelper::pushNotification(
                $request->title_en,
                $request->title_ar,
                $request->description_en,
                $request->description_ar,
                true,
                true,
                $users = null
            );
        } else {
            $userIds = $request->input('user_ids');
            $users = User::whereIn('id', $userIds)->whereNotNull('device_token')->pluck('id')->toArray();
            $result = FirebaseHelper::pushNotification(
                $request->title_en,
                $request->title_ar,
                $request->description_en,
                $request->description_ar,
                true,
                false,
                $users
            );
        }
        if (!$result) {
            toastr()->error('Error,Try Again');
            return redirect()->back();
        }
        return redirect()->route(self::$routePath . 'index')->with('doneMessage', __('backend.addDone'));
    }
}
