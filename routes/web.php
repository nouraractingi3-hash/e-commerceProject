<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\CategoryController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\ProductController;
use App\Http\Controllers\Web\ReviewController;
use Illuminate\Support\Facades\Route;


Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::get('/', [AuthController::class, 'showRegister'])->name('showRegister');
Route::get('/login', [AuthController::class, 'showLogin'])->name('showLogin');
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::delete('/logout', [AuthController::class, 'logout'])->name('logout');
});

//categories
Route::resource('categories', CategoryController::class);

//products
Route::resource('products', ProductController::class);
// Route::get('products', [ProductController::class, 'index'])->name('web.products.index');

//reviews

Route::middleware('auth:sanctum')->group(function () {
    Route::get('products/{product}/reviews/create', [ReviewController::class, 'create'])
        ->name('products.reviews.create');
    Route::post('products/{product}/reviews', [ReviewController::class, 'store'])
        ->name('products.reviews.store');
    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
});

Route::get('products/{product}/reviews', [ReviewController::class, 'index'])
    ->name('products.reviews.index');
