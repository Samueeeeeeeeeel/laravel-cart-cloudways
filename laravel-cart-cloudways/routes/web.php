<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [PagesController::class, 'index'])->name('home');

Route::get('/shop', [ProductController::class, 'index'])->name('shop');
Route::get('/shop{id}', [ProductController::class, 'show'])->name('product');

Route::get('/cart', [CartController::class,'cart'])->name('cart');
