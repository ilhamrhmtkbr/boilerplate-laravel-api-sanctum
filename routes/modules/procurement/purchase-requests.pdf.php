<?php

declare(strict_types=1);

use App\Infrastructure\Procurement\PurchaseRequest\Models\PurchaseRequestModel;
use App\Presentation\Http\Controllers\Procurement\PurchaseRequestPdfController;
use Illuminate\Support\Facades\Route;

Route::get('purchase-requests/export/list-pdf', [PurchaseRequestPdfController::class, 'index'])
    ->can('export', PurchaseRequestModel::class)
    ->name('purchase-requests.export.pdf');

Route::get('purchase-requests/{record}/pdf', [PurchaseRequestPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('purchase-requests.pdf');
