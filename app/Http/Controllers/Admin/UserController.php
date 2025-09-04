<?php

namespace App\Http\Controllers\Admin;

use App\Services\UserService;

class UserController extends BaseController
{
    public function __construct()
    {
        $modelName = 'User';
        $redirectRoute = 'user.index';
        $viewPath = 'admin.users.';
        $requestName = 'UserRequest';
        $this->service = new UserService($modelName, $redirectRoute, $viewPath, $requestName);
    }
}
