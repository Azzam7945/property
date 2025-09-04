<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\FeatureService;
use Illuminate\Http\Request;

class FeatureController extends BaseController
{
    public function __construct()
    {
        $modelName = 'Feature';
        $redirectRoute = 'feature.index';
        $viewPath = 'admin.features.';
        $this->service = new FeatureService($modelName, $redirectRoute, $viewPath);
    }
}
