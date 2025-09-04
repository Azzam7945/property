<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\PlanResource;
use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index()
    {
        // إحضار جميع الخطط من قاعدة البيانات
        $plans = Plan::all();

        // تحويل البيانات إلى JSON باستخدام PlanResource

        return $this->successResponse(__('data_reterived_successfully'),['plans'=>PlanResource::collection($plans)]);


    }}
