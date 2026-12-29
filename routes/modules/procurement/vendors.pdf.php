<?php

declare(strict_types=1);

use App\Infrastructure\Procurement\Vendor\Models\VendorModel;
use App\Presentation\Http\Controllers\Procurement\VendorPdfController;
use Illuminate\Support\Facades\Route;

Route::get('vendors/export/list-pdf', [VendorPdfController::class, 'index'])
    ->can('export', VendorModel::class)
    ->name('vendors.export.pdf');

Route::get('vendors/{record}/pdf', [VendorPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('vendors.pdf');
