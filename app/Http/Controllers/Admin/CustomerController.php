<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
class CustomerController extends Controller
{
    public static $viewpath = 'admin.customers.';
    public function index(){
        $data = User::where('role',User::ROLE_USER)->latest()->get();
        return view(self::$viewpath.'index',compact('data'));
    }
    public function updateActivation (Request $request){
        $request->validate(['id'=>'required']);
        toggleActivationStatus(User::class,$request->id);
        return $this->successResponse('success');
    }
}
