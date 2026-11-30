<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ReviewController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::middleware('auth')->group(function () {
    Route::delete('/logout', [AuthController::class, 'logout']);
});
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::name('api.')->group(function () {
    
//categories
Route::apiResource('/categories', CategoryController::class);

//products
Route::apiResource('/products', ProductController::class);

//reviews
Route::apiResource('/reviews', ReviewController::class);

Route::get('products/{product}/reviews', [ReviewController::class, 'index']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('products/{product}/reviews', [ReviewController::class, 'store']);
    Route::delete('reviews/{review}', [ReviewController::class, 'destroy']);
});
