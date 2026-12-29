<?php

declare(strict_types=1);

use App\Infrastructure\Procurement\PurchaseReturn\Models\PurchaseReturnModel;
use App\Presentation\Http\Controllers\Procurement\PurchaseReturnPdfController;
use Illuminate\Support\Facades\Route;

Route::get('purchase-returns/export/list-pdf', [PurchaseReturnPdfController::class, 'index'])
    ->can('export', PurchaseReturnModel::class)
    ->name('purchase-returns.export.pdf');

Route::get('purchase-returns/{record}/pdf', [PurchaseReturnPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('purchase-returns.pdf');
