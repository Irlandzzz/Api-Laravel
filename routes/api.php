<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;

// Rutas públicas
Route::post('/register', [AuthController::class,'register']);
Route::post('/login', [AuthController::class,'login']);

// Rutas protegidas
Route::middleware('auth:sanctum')->group(function(){
    Route::post('/logout', [AuthController::class,'logout']);
    Route::apiResource('clientes', ClienteController::class);
    Route::apiResource('products', ProductController::class);
    Route::post('/cart/add', [CartController::class,'add']);
    Route::get('/cart', [CartController::class,'view']);
});

// Ruta de prueba
Route::get('/prueba', function(){
    return response()->json(['message'=>'¡API funcionando!']);
});
