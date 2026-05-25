<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\DashboardController;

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

// Shop Routes (Frontend)
Route::get('/', [ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/search', [ShopController::class, 'search'])->name('shop.search');
Route::get('/product/{id}', [ShopController::class, 'show'])->name('shop.show');
Route::get('/cart', [ShopController::class, 'cart'])->name('shop.cart');
Route::post('/cart/add/{variant_id}', [ShopController::class, 'addToCart'])->name('shop.add');
Route::post('/cart/update/{id}', [ShopController::class, 'updateCart'])->name('shop.update');
Route::delete('/cart/remove/{id}', [ShopController::class, 'removeFromCart'])->name('shop.remove');

// Auth Routes
Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{id}/return', [OrderController::class, 'requestReturn'])->name('orders.return');
    Route::post('/orders/{id}/confirm', [OrderController::class, 'confirmReceived'])->name('orders.confirm');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/success/{order_id}', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/checkout/finished', [CheckoutController::class, 'finished'])->name('checkout.finished');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('transactions', TransactionController::class);
    Route::post('/assign-courier/{id}', [DashboardController::class, 'assignCourier'])->name('admin.assign_courier');
    Route::post('/process-return/{id}', [DashboardController::class, 'processReturn'])->name('admin.process_return');
    Route::get('/reports/pdf', [DashboardController::class, 'exportPdf'])->name('admin.reports.pdf');
    Route::get('/reports/excel', [DashboardController::class, 'exportExcel'])->name('admin.reports.excel');
});

// API-like routes for addresses (can be accessible by auth users)
Route::middleware(['auth'])->prefix('api')->group(function() {
    Route::get('/cities', [AddressController::class, 'getCities']);
    Route::get('/districts', [AddressController::class, 'getDistricts']);
    Route::get('/villages', [AddressController::class, 'getVillages']);
});

// Courier Routes
Route::middleware(['auth', 'courier'])->prefix('courier')->name('courier.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\CourierController::class, 'index'])->name('dashboard');
    Route::get('/order/{id}/map', [App\Http\Controllers\CourierController::class, 'showMap'])->name('order.map');
    Route::post('/order/{id}/status', [App\Http\Controllers\CourierController::class, 'updateStatus'])->name('order.status');
    Route::post('/order/{id}/location', [App\Http\Controllers\CourierController::class, 'updateLocation'])->name('order.location');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
