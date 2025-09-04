<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index(){
        $data = Subscription::with('status','plan','user')->latest()->get();
        return view('admin.subscription.index',compact('data'));
    }
    
}
