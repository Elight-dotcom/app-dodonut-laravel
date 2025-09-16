<?php

use App\Http\Controllers\ProductsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('admin/dashboard');
})->name('admin.index');

Route::get('/admin/products', [ProductsController::class, 'index'])->name('admin.products');
Route::post('/admin/products/create', [ProductsController::class, 'create'])->name('admin.products.create');
