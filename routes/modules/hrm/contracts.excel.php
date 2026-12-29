<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Contract\Models\ContractModel;
use App\Presentation\Http\Controllers\HRM\ContractExportController;
use Illuminate\Support\Facades\Route;

Route::get('contracts/export/excel', ContractExportController::class)
    ->can('export', ContractModel::class)
    ->name('contracts.export.excel');
