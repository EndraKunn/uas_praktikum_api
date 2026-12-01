<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BlogController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login']);
Route::post('register', [AuthController::class, 'register']);

// Katalog UMKM - Kategori Publik (Read-Only)
Route::apiResource('categories', CategoryController::class)->only(['index', 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('profile', [AuthController::class, 'profile']);

    // Katalog UMKM - Kategori (Khusus Admin)
    Route::middleware('abilities:categories:manage')->group(function () {
        Route::apiResource('categories', CategoryController::class)->except(['index', 'show']);
    });

    // Katalog UMKM - Produk (Token Abilities + Ownership)
    Route::middleware('abilities:products:read')->group(function () {
        Route::get('/products', [ProductController::class, 'index']);
        Route::get('/products/{product}', [ProductController::class, 'show']);
    });

    Route::middleware('abilities:products:create')->group(function () {
        Route::post('/products', [ProductController::class, 'store']);
    });

    Route::middleware('abilities:products:update')->group(function () {
        Route::put('/products/{product}', [ProductController::class, 'update']);
        Route::patch('/products/{product}', [ProductController::class, 'update']);
    });

    Route::middleware('abilities:products:delete')->group(function () {
        Route::delete('/products/{product}', [ProductController::class, 'destroy']);
    });

    // Modul Blog bawaan praktikum
    Route::post('/blogs', [BlogController::class, 'add']);

    Route::middleware('abilities:blogs:read')->group(function () {
        Route::get('/blogs', [BlogController::class, 'browse']);
        Route::get('/blog/{id}', [BlogController::class, 'read']);
    });

    Route::middleware('abilities:blogs:update')->group(function () {
        Route::put('/blog/{id}', [BlogController::class, 'edit']);
    });

    Route::middleware('abilities:blogs:delete')->group(function () {
        Route::delete('/blog/{id}', [BlogController::class, 'delete']);
    });
});
