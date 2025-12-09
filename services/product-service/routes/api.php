<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\ReviewController;
use App\Http\Controllers\API\InventoryController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::prefix('v1')->group(function () {
    
    // Categories
    Route::get('categories', [CategoryController::class, 'index']);
    Route::get('categories/{category}', [CategoryController::class, 'show']);
    
    // Products
    Route::get('products', [ProductController::class, 'index']);
    Route::get('products/featured', [ProductController::class, 'featured']);
    Route::get('products/{product}', [ProductController::class, 'show']);
    
    // Reviews
    Route::get('products/{product}/reviews', [ReviewController::class, 'index']);
    
    // Inventory (read-only for public)
    Route::get('products/{product}/inventory', [InventoryController::class, 'show']);
});

// Protected routes (require API key)
Route::prefix('v1')->middleware(['api.key'])->group(function () {
    
    // Categories management
    Route::post('categories', [CategoryController::class, 'store']);
    Route::put('categories/{category}', [CategoryController::class, 'update']);
    Route::delete('categories/{category}', [CategoryController::class, 'destroy']);
    
    // Products management
    Route::post('products', [ProductController::class, 'store']);
    Route::put('products/{product}', [ProductController::class, 'update']);
    Route::delete('products/{product}', [ProductController::class, 'destroy']);
    
    // Reviews management
    Route::post('products/{product}/reviews', [ReviewController::class, 'store']);
    Route::put('products/{product}/reviews/{review}', [ReviewController::class, 'update']);
    Route::delete('products/{product}/reviews/{review}', [ReviewController::class, 'destroy']);
    Route::post('products/{product}/reviews/{review}/approve', [ReviewController::class, 'approve']);
    
    // Inventory management
    Route::put('products/{product}/inventory', [InventoryController::class, 'update']);
    Route::post('products/{product}/inventory/reserve', [InventoryController::class, 'reserve']);
    Route::post('products/{product}/inventory/release', [InventoryController::class, 'release']);
});

// Admin routes (require admin role)
Route::prefix('v1/admin')->middleware(['auth:sanctum', 'admin'])->group(function () {
    // Add admin-specific routes here
});
