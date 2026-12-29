<?php

declare(strict_types=1);

use App\Infrastructure\Procurement\Vendor\Models\VendorModel;
use App\Presentation\Http\Controllers\Procurement\VendorExportController;
use Illuminate\Support\Facades\Route;

Route::get('vendors/export/excel', VendorExportController::class)
    ->can('export', VendorModel::class)
    ->name('vendors.export.excel');
