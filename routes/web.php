<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductsController;
use Illuminate\Support\Facades\Route;

Route::get('/',[HomeController::class,'index'] );

Route::view('/products', 'create_product');
Route::post('/products/create', [ProductsController::class, 'create']);
Route::post('/products/flush', [ProductsController::class, 'flush']);
