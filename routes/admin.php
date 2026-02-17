<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProductsController;
use App\Http\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::middleware('guest:admin')->group(function () {
    Route::get('/', [AuthController::class, 'login'])->name('admin.index');
    Route::get('login', [AuthController::class, 'login'])->name('admin.login');
    Route::post('validate', [AuthController::class, 'loginValidate'])->name('admin.validate');
});

// Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
Route::middleware('auth:admin')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('users', [UserController::class, 'index'])->name('admin.users.index');
    Route::get('users/{id}', [UserController::class, 'show'])->name('admin.users.show');
    Route::get('users/edit/{id}', [UserController::class, 'edit'])->name('admin.users.edit');
    Route::post('users/update/{id}', [UserController::class, 'update'])->name('admin.users.update');

    Route::get('products', [ProductsController::class, 'index'])->name('admin.products.index');
    Route::get('products/create', [ProductsController::class, 'create'])->name('admin.products.create');
    Route::post('products/store', [ProductsController::class, 'store'])->name('admin.products.store');
    Route::get('products/edit/{id}', [ProductsController::class, 'edit'])->name('admin.products.edit');
    Route::post('products/update', [ProductsController::class, 'update'])->name('admin.products.update');
    
    Route::get('getUniqueSKU/{name}', [ProductsController::class, 'generateUniqueSKU']);
    Route::get('orders', [OrderController::class, 'index'])->name('admin.orders.index');
    Route::get('orders/view/{id}', [OrderController::class, 'index'])->name('admin.orders.view');
    Route::post('/orders/update', [OrderController::class, 'updateOrder']);

    Route::get('logout', [AuthController::class, 'logout'])->name('admin.logout');
});
