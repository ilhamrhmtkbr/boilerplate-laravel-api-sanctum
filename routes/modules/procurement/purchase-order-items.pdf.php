<?php

declare(strict_types=1);

use App\Infrastructure\Procurement\PurchaseOrderItem\Models\PurchaseOrderItemModel;
use App\Presentation\Http\Controllers\Procurement\PurchaseOrderItemPdfController;
use Illuminate\Support\Facades\Route;

Route::get('purchase-order-items/export/list-pdf', [PurchaseOrderItemPdfController::class, 'index'])
    ->can('export', PurchaseOrderItemModel::class)
    ->name('purchase-order-items.export.pdf');

Route::get('purchase-order-items/{record}/pdf', [PurchaseOrderItemPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('purchase-order-items.pdf');
