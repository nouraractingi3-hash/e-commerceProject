<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\CategoryController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\OrderController;
use App\Http\Controllers\Web\ProductController;
use App\Http\Controllers\Web\ReviewController;
use Illuminate\Support\Facades\Route;


Route::get('/', [AuthController::class, 'showRegister'])->name('showRegister');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::get('/login', [AuthController::class, 'showLogin'])->name('showLogin');
Route::post('/login', [AuthController::class, 'login'])->name('login');

//auth routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('categories', CategoryController::class)->except(['index', 'show']);

    Route::resource('products', ProductController::class)->except(['index', 'show']);

    Route::resource('orders', OrderController::class);

    Route::get('products/{product}/reviews/create', [ReviewController::class, 'createProduct'])
        ->name('products.reviews.create');
    Route::get('orders/{order}/reviews/create', [ReviewController::class, 'createOrder'])
        ->name('orders.reviews.create');
    Route::post('products/{product}/reviews', [ReviewController::class, 'storeProductReview'])
        ->name('products.reviews.store');

    Route::post('orders/{order}/reviews', [ReviewController::class, 'storeOrderReview'])
        ->name('orders.reviews.store');

    Route::get('/reviews', [ReviewController::class, 'indexProduct'])->name('reviews.index');
});

//guest routes
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::resource('categories', CategoryController::class)->only(['index', 'show']);
Route::resource('products', ProductController::class)->only(['index', 'show']);
