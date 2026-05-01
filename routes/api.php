<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\V1\ProductController;

Route::get('products/low-stock', [ProductController::class, 'lowStock']);
Route::post('products/{product}/stock', [ProductController::class, 'adjustStock']);
Route::apiResource('products', ProductController::class);
