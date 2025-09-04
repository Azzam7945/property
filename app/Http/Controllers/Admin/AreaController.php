<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AreaService;
use Illuminate\Http\Request;

class AreaController extends BaseController
{
    public function __construct()
    {
        $modelName = 'Area';
        $redirectRoute = 'area.index';
        $viewPath = 'admin.areas.';
        $this->service = new AreaService($modelName, $redirectRoute, $viewPath);
    }
}
