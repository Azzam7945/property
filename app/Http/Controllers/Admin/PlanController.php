<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PlanService;
use Illuminate\Http\Request;

class PlanController extends BaseController
{
    public function __construct()
    {
        $modelName = 'Plan';
        $redirectRoute = 'plan.index';
        $viewPath = 'admin.plans.';
        $this->service = new PlanService($modelName, $redirectRoute, $viewPath);
    }
}
