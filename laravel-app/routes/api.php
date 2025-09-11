<?php

use App\Http\Controllers\NewsLetterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\OrderController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;

Route::post('/signup', [UserController::class, 'signup']);
Route::post('/newsletter', [NewsLetterController::class, 'subscribe'])->name('newsletter');
// Route::post('/signin', [UserController::class, 'signin']);

Route::get('/products', [ProductController::class, 'allproducts']);
Route::get('/categories', [ProductCategoryController::class, 'getCategories']);
Route::post('/initialize-payment', [OrderController::class, 'initializePayment']);
Route::get('/payment/callback/{orderId}', [OrderController::class, 'paymentCallback']);