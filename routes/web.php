<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return redirect('/products');
});
Route::get('/products', [ProductController::class, 'showProducts'])->name('products');

Route::middleware('guest')->group(function () {
    Route::get('/login', [UserController::class, 'showLogin'])->name('login');
    Route::post('/login', [UserController::class, 'login']);

    Route::get('/signup', [UserController::class, 'showRegister'])->name('register');
    Route::post('/signup', [UserController::class, 'regestration']);
});

Route::post('/logout', [UserController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');
