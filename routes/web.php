<?php

use App\Http\Controllers\Api\ProductController as ApiProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TopUpController;
use Illuminate\Support\Facades\Route;

Route::get('/', TopUpController::class)->name('top-up');
Route::get('/api/products', ApiProductController::class)->name('api.products');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
