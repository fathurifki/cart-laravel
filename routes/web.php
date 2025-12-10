<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StoreController;

// Route::get('/', function () {
//     return redirect()->route('todos.index');
// });

// Route::resource('todos', TodoController::class);

// Route::patch('todos/{id}/toggle', [TodoController::class, 'toggle'])
//     ->name('todos.toggle');


Route::get('/', function() {
    return redirect()->route('catalog.auth.login');
});

Route::prefix('catalog')->name('catalog.')->group(function() {
    Route::prefix('auth')->name('auth.')->group(function() {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login']);
    });
    Route::prefix('store')->name('store.')->group(function() {
        Route::get('/', [StoreController::class, 'index'])->name('index');
        Route::get('/detail/{id}', [StoreController::class, 'getDetailItem'])->name('detail');
        Route::get('/cart', [StoreController::class, 'cart'])->name('cart');
        Route::post('/cart/{id}', [StoreController::class, 'addToCart'])->name('cart.add');
        Route::delete('/cart/{id}', [StoreController::class, 'removeCart'])->name('cart.remove');
        Route::get('/profile{id}', [StoreController::class, 'profile'])->name('profile');
    });
});
