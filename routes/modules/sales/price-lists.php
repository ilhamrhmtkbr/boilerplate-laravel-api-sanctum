<?php

declare(strict_types=1);

use App\Infrastructure\Sales\PriceList\Models\PriceListModel;
use App\Presentation\Http\Controllers\Sales\PriceListController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/sales (wajib login).
Route::prefix('price-lists')->name('price-lists.')->group(function (): void {
    Route::get('/', [PriceListController::class, 'index'])
        ->can('viewAny', PriceListModel::class)->name('index');
    Route::post('/', [PriceListController::class, 'store'])
        ->can('create', PriceListModel::class)->name('store');
    Route::get('{record}', [PriceListController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [PriceListController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [PriceListController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
