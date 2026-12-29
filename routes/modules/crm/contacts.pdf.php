<?php

declare(strict_types=1);

use App\Infrastructure\CRM\Contact\Models\ContactModel;
use App\Presentation\Http\Controllers\CRM\ContactPdfController;
use Illuminate\Support\Facades\Route;

Route::get('contacts/export/list-pdf', [ContactPdfController::class, 'index'])
    ->can('export', ContactModel::class)
    ->name('contacts.export.pdf');

Route::get('contacts/{record}/pdf', [ContactPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('contacts.pdf');
