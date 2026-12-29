<?php

declare(strict_types=1);

use App\Infrastructure\Inventory\Product\Models\ProductModel;
use App\Presentation\Http\Controllers\Inventory\ProductController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/inventory (wajib login).
Route::prefix('products')->name('products.')->group(function (): void {
    Route::get('/', [ProductController::class, 'index'])
        ->can('viewAny', ProductModel::class)->name('index');
    Route::post('/', [ProductController::class, 'store'])
        ->can('create', ProductModel::class)->name('store');
    Route::get('{record}', [ProductController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [ProductController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [ProductController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
