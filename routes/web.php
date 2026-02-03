<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\OderController;
use App\Http\Controllers\AuthAdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')
->prefix('category')
->controller(CategoryController::class)
->name('category.')
->group(function(){
    Route::get('/' , 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/store','store')->name('store');
    Route::get('/edit/{id}', 'edit')->name('edit');
    Route::post('/update/{id}', 'update')->name('update');
    Route::get('/destroy/{id}','destroy')->name('destroy');
});

Route::middleware('auth')
->prefix('product')
->controller(ProductController::class)
->name('product.')
->group(function(){
    Route::get('/','index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/edit/{id}', 'edit')->name('edit');
    Route::post('/update/{id}', 'update')->name('update');
    Route::get('/destroy/{id}','destroy')->name('destroy');
});

Route::middleware('auth')
->prefix('order')
->controller(OderController::class)
->name('order.')
->group(function(){
    Route::get('/' ,'index')->name('index');
    Route::get('/{id}', 'show')->name('show');
    Route::post('/{id}/confirm', 'confirm')->name('confirm');
});

Route::middleware('auth')
->prefix('customer')
->controller(CustomerController::class)
->name('customer.')
->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{id}/show', 'show')->name('show');
    Route::post('/{id}/toggle', 'toggleStatus')->name('toggle');
    });

Route::get('/admin/reports', [ReportController::class, 'index'])->name('report.index');

Route::middleware('auth')->get('home', [AuthAdminController::class,'home'])->name('home');
Route::get('login', [AuthAdminController::class,'login'])->name('login');
Route::post('postLogin', [AuthAdminController::class,'postLogin'])->name('postLogin');
Route::post('logout' ,[AuthAdminController::class,'logout'] )->name('logout');