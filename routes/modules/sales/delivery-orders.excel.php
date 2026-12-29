<?php

declare(strict_types=1);

use App\Infrastructure\Sales\DeliveryOrder\Models\DeliveryOrderModel;
use App\Presentation\Http\Controllers\Sales\DeliveryOrderExportController;
use Illuminate\Support\Facades\Route;

Route::get('delivery-orders/export/excel', DeliveryOrderExportController::class)
    ->can('export', DeliveryOrderModel::class)
    ->name('delivery-orders.export.excel');
