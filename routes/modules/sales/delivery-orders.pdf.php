<?php

declare(strict_types=1);

use App\Infrastructure\Sales\DeliveryOrder\Models\DeliveryOrderModel;
use App\Presentation\Http\Controllers\Sales\DeliveryOrderPdfController;
use Illuminate\Support\Facades\Route;

Route::get('delivery-orders/export/list-pdf', [DeliveryOrderPdfController::class, 'index'])
    ->can('export', DeliveryOrderModel::class)
    ->name('delivery-orders.export.pdf');

Route::get('delivery-orders/{record}/pdf', [DeliveryOrderPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('delivery-orders.pdf');
