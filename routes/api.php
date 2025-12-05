<?php


use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;

use Illuminate\Support\Facades\Route;

Route::get('/products', [ProductController::class, 'index']);
Route::post('/products', [ProductController::class, 'store']);
Route::post('/products/{product}/buy', [CartController::class, 'addToCart']);
Route::get('/cart', [CartController::class, 'index']);
Route::post('/cart/{cartItem}/plus', [CartController::class, 'plus']);
Route::post('/cart/{cartItem}/minus', [CartController::class, 'minus']);
Route::delete('/cart/{cartItem}', [CartController::class, 'discard']);
Route::post('/cart/checkout', [CartController::class, 'checkout']);
