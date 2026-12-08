<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'showLogin'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest');

// halaman yang hanya bisa diakses setelah login
Route::middleware(['auth'])->group(function () {

Route::get('/dashboard', function () {
    return view('dashboard');
    })->name('dashboard');    

Route::get('/', function () {
    return redirect()->route('dashboard');
    });

Route::resource('products', ProductController::class)
    ->only(['index', 'store', 'update', 'destroy']);    

Route::resource('categories', CategoryController::class)
    ->only(['index', 'store', 'update', 'destroy']);    

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');    
});