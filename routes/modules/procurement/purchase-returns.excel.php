<?php

declare(strict_types=1);

use App\Infrastructure\Procurement\PurchaseReturn\Models\PurchaseReturnModel;
use App\Presentation\Http\Controllers\Procurement\PurchaseReturnExportController;
use Illuminate\Support\Facades\Route;

Route::get('purchase-returns/export/excel', PurchaseReturnExportController::class)
    ->can('export', PurchaseReturnModel::class)
    ->name('purchase-returns.export.excel');
