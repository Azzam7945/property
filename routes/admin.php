<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AreaController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\BrokerController;
use App\Http\Controllers\Admin\FeatureController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\PropertyController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Http\Controllers\Admin\WalletController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['middleware' => ['auth', 'dashboard']], function () {
    Route::controller(HomeController::class)->name('home.')->group(function ($route) {
        $route->get('', 'home')->name('index');
    });
    
    Route::controller(EmployeeController::class)->prefix('employees')->name('employee.')->group(function($route){
        $route->get('','getEmployees')->name('index');
        $route->post('store','store')->name('store');
        $route->put('update','update')->name('update');
        $route->delete('destroy/{id}','destroy')->name('destroy');
        $route->post('updateActivation','updateActivation')->name('updateActivation');
    });
    Route::controller(CustomerController::class)->prefix('customers')->name('customer.')->group(function($route){
        $route->get('','index')->name('index');
        $route->post('updateActivation','updateActivation')->name('updateActivation');
    });
    Route::controller(BrokerController::class)->prefix('brokers')->name('broker.')->group(function($route){
        $route->get('','index')->name('index');
        $route->post('updateActivation','updateActivation')->name('updateActivation');
    });
    Route::controller(CityController::class)->prefix('cities')->name('city.')->group(function($route){
        $route->get('','index')->name('index');
        $route->post('store','store')->name('store');
        $route->put('update','update')->name('update');
        $route->delete('destroy/{id}','destroy')->name('destroy');
        $route->post('updateActivation','updateActivation')->name('updateActivation');
        $route->get('related-areas','relatedAreas')->name('relatedAreas');
    });
    Route::controller(AreaController::class)->prefix('areas')->name('area.')->group(function($route){
        $route->post('store','store')->name('store');
        $route->put('update','update')->name('update');
        $route->delete('destroy/{id}','destroy')->name('destroy');
        $route->post('updateActivation','updateActivation')->name('updateActivation');
    });
    Route::controller(CategoryController::class)->prefix('categories')->name('category.')->group(function($route){
        $route->get('','index')->name('index');
        $route->post('store','store')->name('store');
        $route->put('update','update')->name('update');
        $route->delete('destroy/{id}','destroy')->name('destroy');
        $route->post('updateActivation','updateActivation')->name('updateActivation');
    });
    Route::controller(FeatureController::class)->prefix('features')->name('feature.')->group(function($route){
        $route->get('','index')->name('index');
        $route->post('store','store')->name('store');
        $route->put('update','update')->name('update');
        $route->delete('destroy/{id}','destroy')->name('destroy');
        $route->post('updateActivation','updateActivation')->name('updateActivation');
    });
    Route::controller(PlanController::class)->prefix('plans')->name('plan.')->group(function($route){
        $route->get('','index')->name('index');
        $route->post('store','store')->name('store');
        $route->put('update','update')->name('update');
        $route->delete('destroy/{id}','destroy')->name('destroy');
    });
    Route::controller(PropertyController::class)->prefix('properties')->name('property.')->group(function($route){
        $route->get('','index')->name('index');
        $route->get('show/{id}','show')->name('show');
        $route->get('user/{id}','userProperties')->name('user');
        $route->post('update-status','updateStatus')->name('updateStatus');
        $route->post('update-activation','updateActivation')->name('updateActivation');

    });
    Route::controller(NotificationController::class)->prefix('notifications')->name('notification.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('store', 'store')->name('store');
    });
    Route::controller(SubscriptionController::class)->prefix('subscriptions')->name('subscription.')->group(function () {
        Route::get('', 'index')->name('index');

    });
    Route::controller(BannerController::class)->prefix('banners')->name('banner.')->group(function($route){
        $route->get('','index')->name('index');
        $route->post('store','store')->name('store');
        $route->put('update','update')->name('update');
        $route->delete('destroy/{id}','destroy')->name('destroy');
        $route->post('accept','accept')->name('accept');
    });
    Route::controller(WalletController::class)->prefix('wallets')->name('wallet.')->group(function($route){
        $route->get('','index')->name('index');
        $route->post('store','store')->name('store');
        $route->post('charge','charge')->name('charge');
        $route->get('transactions/{id}','transactions')->name('transactions');

    });
});
