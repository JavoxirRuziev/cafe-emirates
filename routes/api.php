<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DishController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\OrderController;

// auth
Route::post('/auth/login',  [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->post('/auth/logout', [AuthController::class, 'logout']);
Route::middleware('auth:sanctum')->get('/user', fn(Request $r) => $r->user());

// public data
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/dishes',     [DishController::class, 'index']);
Route::get('/dishes/{dish:slug}', [DishController::class, 'show']);

// cart (only auth)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/cart', [CartController::class, 'show']);
    Route::post('/cart/inc/{dish}', [CartController::class, 'inc']);
    Route::post('/cart/dec/{dish}', [CartController::class, 'dec']);
    Route::delete('/cart', [CartController::class, 'clear']);

    Route::post('/orders', [OrderController::class,'createFromCart']);
    Route::get('/orders',  [OrderController::class,'myOrders']);
});

// admin orders (only admin)
Route::middleware(['auth:sanctum','admin'])->group(function () {
    Route::get('/admin/orders', [OrderController::class,'adminOrders']);
});
