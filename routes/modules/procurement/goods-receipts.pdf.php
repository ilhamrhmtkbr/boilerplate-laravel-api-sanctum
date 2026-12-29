<?php

declare(strict_types=1);

use App\Infrastructure\Procurement\GoodsReceipt\Models\GoodsReceiptModel;
use App\Presentation\Http\Controllers\Procurement\GoodsReceiptPdfController;
use Illuminate\Support\Facades\Route;

Route::get('goods-receipts/export/list-pdf', [GoodsReceiptPdfController::class, 'index'])
    ->can('export', GoodsReceiptModel::class)
    ->name('goods-receipts.export.pdf');

Route::get('goods-receipts/{record}/pdf', [GoodsReceiptPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('goods-receipts.pdf');
