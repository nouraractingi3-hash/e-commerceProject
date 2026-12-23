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


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->name('.api')->group(function () {
    Route::delete('/logout', [AuthController::class, 'logout']);

    //categories
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{category}', [CategoryController::class, 'show']);

    //products
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{product}', [ProductController::class, 'show']);

    //reviews
    Route::apiResource('/reviews', ReviewController::class)->except(['index', 'store']);
    //orders
    Route::apiResource('/orders', OrderController::class);
    Route::post('products/{product}/reviews', [ReviewController::class, 'storeForProduct']);
    Route::post('orders/{order}/reviews', [ReviewController::class, 'storeForOrder']);
    Route::get('products/{product}/reviews', [ReviewController::class, 'indexProduct']);
    Route::get('orders/{order}/reviews', [ReviewController::class, 'indexOrder']);
});


Route::middleware('isAdmin')->middleware('auth:sanctum')->name('.api')->group(function () {
    Route::apiResource('/categories', CategoryController::class)->except(['index', 'show']);
    Route::apiResource('/products', ProductController::class)->except(['index', 'show']);
});
