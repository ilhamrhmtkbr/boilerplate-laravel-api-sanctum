<?php

declare(strict_types=1);

use App\Infrastructure\Procurement\PurchaseRequest\Models\PurchaseRequestModel;
use App\Presentation\Http\Controllers\Procurement\PurchaseRequestExportController;
use Illuminate\Support\Facades\Route;

Route::get('purchase-requests/export/excel', PurchaseRequestExportController::class)
    ->can('export', PurchaseRequestModel::class)
    ->name('purchase-requests.export.excel');
