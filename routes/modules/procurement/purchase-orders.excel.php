<?php

declare(strict_types=1);

use App\Infrastructure\Procurement\PurchaseOrder\Models\PurchaseOrderModel;
use App\Presentation\Http\Controllers\Procurement\PurchaseOrderExportController;
use Illuminate\Support\Facades\Route;

Route::get('purchase-orders/export/excel', PurchaseOrderExportController::class)
    ->can('export', PurchaseOrderModel::class)
    ->name('purchase-orders.export.excel');
