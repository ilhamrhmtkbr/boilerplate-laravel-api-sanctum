<?php

declare(strict_types=1);

use App\Infrastructure\Inventory\StockOpname\Models\StockOpnameModel;
use App\Presentation\Http\Controllers\Inventory\StockOpnameController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/inventory (wajib login).
Route::prefix('stock-opnames')->name('stock-opnames.')->group(function (): void {
    Route::get('/', [StockOpnameController::class, 'index'])
        ->can('viewAny', StockOpnameModel::class)->name('index');
    Route::post('/', [StockOpnameController::class, 'store'])
        ->can('create', StockOpnameModel::class)->name('store');
    Route::get('{record}', [StockOpnameController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [StockOpnameController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [StockOpnameController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
