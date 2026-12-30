<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;

Route::prefix('v1')->group(function () {
    Route::post('/auth/login',[AuthController::class,'login'])->middleware('throttle:auth');
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout',[AuthController::class,'logout']);
        Route::get('/auth/me',[AuthController::class,'me']);
        Route::middleware('permission:products.view')->get('/admin/products',fn()=>response()->json(['message'=>'Products endpoint scaffold']));
    });
});
