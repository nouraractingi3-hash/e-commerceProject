<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ReviewController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::middleware('auth:sanctum')->name('.api')->group(function () {
    Route::delete('/logout', [AuthController::class, 'logout']);
    //categories
    Route::get('/categories', [CategoryController::class, 'index']);

    //products
    Route::get('/products', [ProductController::class, 'index']);

    //reviews
    Route::apiResource('/reviews', ReviewController::class)->except(['index', 'store']);

    Route::post('products/{product}/reviews', [ReviewController::class, 'storeForProduct']);
    Route::post('orders/{order}/reviews', [ReviewController::class, 'storeForOrder']);
    Route::get('products/{product}/reviews', [ReviewController::class, 'indexProduct']);
    Route::get('orders/{order}/reviews', [ReviewController::class, 'indexOrder']);
    Route::delete('reviews/{review}', [ReviewController::class, 'destroy']);

    //orders
    Route::apiResource('/orders', OrderController::class);
});
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ->name('.api')
Route::middleware('IsAdmin')->group(function () {
    Route::apiResource('/categories', CategoryController::class)->except(['index']);
    Route::apiResource('/products', ProductController::class)->except(['index']);
});
