<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\sneakerController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\PriceController;




Route::get('/', function () {
    return view('welcome');
});

Route::get('/over', function () {
    return view('over');
});

Route::get('/contact', function () {
    return view('contact');
});


Route::get('/sneakers', [sneakerController::class, 'sneakers']);
Route::get('/sneakers/{sneaker}', [sneakerController::class, 'show']);
Route::resource('brands', BrandController::class);
Route::get('/reviews', [ReviewController::class, 'index']);
Route::get('/prices', [PriceController::class, 'index']);
Route::get('/orders', [OrderController::class, 'index']);