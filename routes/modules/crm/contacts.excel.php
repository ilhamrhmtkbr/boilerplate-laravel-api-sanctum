<?php

declare(strict_types=1);

use App\Infrastructure\CRM\Contact\Models\ContactModel;
use App\Presentation\Http\Controllers\CRM\ContactExportController;
use Illuminate\Support\Facades\Route;

Route::get('contacts/export/excel', ContactExportController::class)
    ->can('export', ContactModel::class)
    ->name('contacts.export.excel');
