<?php

declare(strict_types=1);

use App\Infrastructure\CRM\Contact\Models\ContactModel;
use App\Presentation\Http\Controllers\CRM\ContactController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /api/v1/crm (wajib login).
Route::prefix('contacts')->name('contacts.')->group(function (): void {
    Route::get('/', [ContactController::class, 'index'])
        ->can('viewAny', ContactModel::class)->name('index');
    Route::post('/', [ContactController::class, 'store'])
        ->can('create', ContactModel::class)->name('store');
    Route::get('{record}', [ContactController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::match(['put', 'patch'], '{record}', [ContactController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [ContactController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
