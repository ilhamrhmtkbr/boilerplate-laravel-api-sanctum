<?php

declare(strict_types=1);

use App\Infrastructure\Procurement\GoodsReceipt\Models\GoodsReceiptModel;
use App\Presentation\Http\Controllers\Procurement\GoodsReceiptExportController;
use Illuminate\Support\Facades\Route;

Route::get('goods-receipts/export/excel', GoodsReceiptExportController::class)
    ->can('export', GoodsReceiptModel::class)
    ->name('goods-receipts.export.excel');
