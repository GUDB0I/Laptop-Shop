<?php

use App\Http\Controllers\Customer\CustomerAuthController;
use App\Http\Controllers\Customer\CustomerOrderController;
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\ManageAccountController;
use Illuminate\Routing\RouteUrlGenerator;
use Illuminate\Support\Facades\Route;

Route::middleware('auth.customer')->get('/user', [HomeController::class, 'index'])->name('homecustomer');
Route::middleware('auth.customer')->get('/search', [HomeController::class, 'search'])->name('search');
Route::middleware('auth.customer')->get('/product/{id}', [HomeController::class, 'show'])->name('product.show');

Route::controller(CustomerAuthController::class)
->prefix('customer')
->name('customer.')
->group(function(){
    Route::get('/login','login')->name('login');
    Route::post('/postLogin','postLogin')->name('postLogin');
    Route::get('/register','register')->name('register');
    Route::post('/postRegisger','postRegister')->name('postRegister');
    Route::post('/logout','logout')->name('logout');
});

Route::middleware('auth.customer')->post('/order/{productId}', [CustomerOrderController::class, 'store'])->name('order.store');
Route::middleware('auth.customer')->get('/orders', [CustomerOrderController::class, 'index'])->name('customer.orders');
Route::middleware('auth.customer')->get('/orders/{id}', [CustomerOrderController::class, 'show'])->name('customer.orders.show');
Route::get('/destroy/{id}', [CustomerOrderController::class, 'destroy'])->name('destroy');

Route::middleware('auth.customer')->group(function () {
    Route::get('/account', [ManageAccountController::class, 'profile'])->name('customer.profile');
    Route::post('/account', [ManageAccountController::class, 'updateAccount'])->name('customer.profile.update');
});

Route::middleware('auth.customer')->get('/contact', [HomeController::class, 'contact'])->name('contact');