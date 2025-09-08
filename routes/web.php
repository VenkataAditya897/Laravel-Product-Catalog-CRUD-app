<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;


Route::get('products/trashed', [ProductController::class, 'trashed'])->name('products.trashed');
Route::post('products/{product}/restore', [ProductController::class, 'restore'])->name('products.restore');
Route::delete('products/{product}/force-delete', [ProductController::class, 'forceDelete'])->name('products.forceDelete');
Route::post('products/bulk-action', [ProductController::class, 'bulkAction'])->name('products.bulkAction');

Route::resource('products', ProductController::class);
Route::get('/', fn() => redirect()->route('products.index'));
