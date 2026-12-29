<?php

declare(strict_types=1);

use App\Infrastructure\Procurement\PurchaseOrder\Models\PurchaseOrderModel;
use App\Presentation\Http\Controllers\Procurement\PurchaseOrderPdfController;
use Illuminate\Support\Facades\Route;

Route::get('purchase-orders/export/list-pdf', [PurchaseOrderPdfController::class, 'index'])
    ->can('export', PurchaseOrderModel::class)
    ->name('purchase-orders.export.pdf');

Route::get('purchase-orders/{record}/pdf', [PurchaseOrderPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('purchase-orders.pdf');
