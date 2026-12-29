<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\CRM;

use App\Infrastructure\CRM\Contact\Models\ContactModel;
use App\Infrastructure\CRM\Contact\Persistence\ContactQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Contact: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class ContactPdfController
{
    public function index(ListRequest $request, ContactQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Contact List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (ContactModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('contacts.pdf');
    }

    public function show(ContactModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Contact #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('contacts-'.$record->getKey().'.pdf');
    }
}
