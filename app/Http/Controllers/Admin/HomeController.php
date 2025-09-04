<?php

namespace App\Http\Controllers\Admin;

use App\Models\City;
use App\Models\User;
use App\Models\Status;
use App\Models\Property;
use App\Models\Subscription;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function home()
    {
        $propertiesCount = Property::count();
        $customersCount = User::where('role', 'customer')->count();
        $brokersCount = User::where('role', 'broker')->count();
    
        $monthlyRevenue = Subscription::whereHas('plan')
            ->selectRaw('SUM(plans.price) as total_revenue, MONTH(subscriptions.created_at) as month')
            ->join('plans', 'subscriptions.plan_id', '=', 'plans.id')
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('total_revenue', 'month')
            ->toArray();
    
        $totalAmount = array_sum($monthlyRevenue);
    
        $cities = City::all();
        $bestBrokers = User::where('role', 'broker')
            ->withCount('property')
            ->orderBy('property_count', 'desc')
            ->limit(5)
            ->get();
    
            $propertyCategoryData = Property::selectRaw('count(*) as count, category_id')
            ->groupBy('category_id')
            ->with('category')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->category->title_en => $item->count];
            })
            ->toArray();
            $cities = City::withCount('properties')
            ->get()
            ->mapWithKeys(function ($city) {
                return [$city->title_en => $city->properties_count];
            })
            ->toArray();
    
        return view('admin.home', compact('propertiesCount', 'customersCount', 'brokersCount', 'totalAmount', 'cities', 'bestBrokers', 'monthlyRevenue', 'propertyCategoryData'));
    }
}