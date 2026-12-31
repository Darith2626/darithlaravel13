<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home'); 
});

Route::get('/product', [ProductController::class, 'create']);

Route::post('/product', [ProductController::class, 'store'])->name('products.store');

Route::get('/products/list', [ProductController::class, 'index'])->name('products.list');

Route::get('/products/edit/{productid}', [ProductController::class, 'edit'])->name('products.edit');

Route::put('/products/update/{productid}', [ProductController::class, 'update'])->name('products.update');

Route::get('/products/delete/{productid}', [ProductController::class, 'delete'])->name('products.delete');

Route::delete('/products/delete/{productid}', [ProductController::class, 'destroy'])->name('products.destroy');

