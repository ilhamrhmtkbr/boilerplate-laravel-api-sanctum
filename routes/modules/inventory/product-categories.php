<?php

declare(strict_types=1);

use App\Infrastructure\Inventory\ProductCategory\Models\ProductCategoryModel;
use App\Presentation\Http\Controllers\Inventory\ProductCategoryController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/inventory (wajib login).
Route::prefix('product-categories')->name('product-categories.')->group(function (): void {
    Route::get('/', [ProductCategoryController::class, 'index'])
        ->can('viewAny', ProductCategoryModel::class)->name('index');
    Route::post('/', [ProductCategoryController::class, 'store'])
        ->can('create', ProductCategoryModel::class)->name('store');
    Route::get('{record}', [ProductCategoryController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [ProductCategoryController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [ProductCategoryController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
