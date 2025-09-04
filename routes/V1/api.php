<?php
use App\Http\Controllers\Api\V1\HomeController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BannerController;
use App\Http\Controllers\Api\V1\BrokerController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\FeatureController;
use App\Http\Controllers\Api\V1\PlanController;
use App\Http\Controllers\Api\V1\PropertyController;
use App\Http\Controllers\Api\V1\RegionController;
use App\Http\Controllers\Api\V1\SubscriptionController;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Controllers\Api\V1\WalletController;
use App\Http\Controllers\Api\V1\WishlistController;
use Illuminate\Support\Facades\Route;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::controller(AuthController::class)->group(function ($route) {
    $route->post('register', 'register');
    $route->post('login', 'login');
    $route->get('send-code','sendCode');
    $route->patch('verify', 'verifyAccount');
    $route->patch('verify-reset', 'verifyReset');
    $route->patch('reset-password', 'resetPassword');
});
Route::controller(RegionController::class)->group(function ($route) {
    $route->get('cities', 'cities');
    $route->get('areas', 'areas');
});


Route::controller(CategoryController::class)->prefix('categories')->group(function($route){
    $route->get('','all');
});


Route::controller(PropertyController::class)->prefix('properties')->group(function($route){
    $route->get('get-by-category/{id}','getByCategory');
    $route->get('all-property','getall');
    $route->get('top-views','topViews');
    $route->get('get-by-broker/{id}','getbybroker');
});
Route::controller(BannerController::class)->group(function($route){
    $route->get('banners-display','banners');
});
Route::controller(PlanController::class)->group(function($route){
    $route->get('plans-display','index');

});


Route::controller(HomeController::class)->group(function($route){
    $route->get('home','index');
    $route->get('get-notifications','getNotifications');
});
Route::group(['middleware' => ['auth:sanctum,secret','active']], function () {
    Route::controller(AuthController::class)->group(function ($route) {
        $route->post('logout', 'logout');
        $route->patch('update-device-token', 'updateDeviceToken');
    });
    Route::controller(UserController::class)->group(function ($route) {
        $route->get('profile', 'getProfile');
        $route->put('update-profile', 'updateProfile');
        $route->patch('change-password', 'changePassword');
    });
    Route::controller(WishlistController::class)->prefix('wishlist')->group(function($route){
        $route->get('','getWishlist');
        $route->post('add-remove','addOrRemove');
    });

    Route::controller(FeatureController::class)->prefix('features')->group(function ($route) {
        $route->get('', 'all');
    });

    Route::controller(PropertyController::class)->prefix('properties')->group(function($route){
        $route->post('add-property','addProperty');
        $route->post('update-property/{id}','updateProperty');
        $route->get('filter-search','filterProperties');
        $route->get('my-property','myproperty');
        $route->post('upload-file','uploadFile');

    });
    Route::controller(BannerController::class)->group(function($route){
        $route->post('add-banner','addBanner');
    });
    Route::controller(WalletController::class)->prefix('wallets')->group(function($route){
        $route->get('show-wallet','show');
        $route->post('add-balance/{id}','addBalance');
        $route->post('deduct-balance/{id}','deductBalance');
        $route->get('Transactions','transactions');
    });


    Route::controller(SubscriptionController::class)->group(function($route){

        $route->get('show-subscription','show');
        $route->post('request-subscription','requestSubscription');





    });


});
