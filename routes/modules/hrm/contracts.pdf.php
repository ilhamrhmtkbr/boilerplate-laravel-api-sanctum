<?php

declare(strict_types=1);

use App\Infrastructure\HRM\Contract\Models\ContractModel;
use App\Presentation\Http\Controllers\HRM\ContractPdfController;
use Illuminate\Support\Facades\Route;

Route::get('contracts/export/list-pdf', [ContractPdfController::class, 'index'])
    ->can('export', ContractModel::class)
    ->name('contracts.export.pdf');

Route::get('contracts/{record}/pdf', [ContractPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('contracts.pdf');
