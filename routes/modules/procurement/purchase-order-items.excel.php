<?php

declare(strict_types=1);

use App\Infrastructure\Procurement\PurchaseOrderItem\Models\PurchaseOrderItemModel;
use App\Presentation\Http\Controllers\Procurement\PurchaseOrderItemExportController;
use Illuminate\Support\Facades\Route;

Route::get('purchase-order-items/export/excel', PurchaseOrderItemExportController::class)
    ->can('export', PurchaseOrderItemModel::class)
    ->name('purchase-order-items.export.excel');
