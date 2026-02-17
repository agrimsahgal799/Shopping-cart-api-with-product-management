<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\StripeWebhookController;
use App\Http\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::controller(AuthController::class)->group(function(){
    Route::post('/login', 'login');
    Route::post('/register','register');
    Route::get('/users','getUsers');
});

Route::controller(ApiController::class)->group(function(){
    Route::get('/products','products');
    Route::get('/products/{slug}','productDetails');
    Route::post('/createcart','createcart');
    Route::post('/managecart','managecart');
    Route::post('/handlecart','handleCart');
    Route::post('/cartcount','getCartCount');
    Route::post('/getcart','getCartItems');
    Route::post('/usercart','getUserCart');
    Route::post('/removecart','removeCart');
    Route::post('/iscartexist','checkCartProductExist');
    Route::get('/posts','getPosts');
    Route::put('/update_profile','updateProfile');
    Route::get('/profile/{user_id}','userProfile');
    Route::post('/validatecart', 'validateCart');
});


// Route::middleware('auth:sanctum')->group(function () {
    Route::post('/create-checkout-session', [StripeController::class, 'createSession']);
// });

Route::controller(StripeWebhookController::class)->group(function(){
    Route::post('/stripe/webhook', 'handle');
    Route::post('/confirm-order', 'confirm');
    Route::post('/place-order', 'placeOrder');
});

