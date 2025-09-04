<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BrokerController extends Controller
{
    public static $viewpath = 'admin.brokers.';
    public function index(){
        $data = User::where('role',User::ROLE_BROKER)->latest()->get();
        return view(self::$viewpath.'index',compact('data'));
    }
    public function updateActivation (Request $request){
        $request->validate(['id'=>'required']);
        toggleActivationStatus(User::class,$request->id);
        return $this->successResponse('success');
    }}
