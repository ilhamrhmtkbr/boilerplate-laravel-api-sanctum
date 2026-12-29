<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\CRM;

use App\Infrastructure\CRM\Contact\Exports\ContactExport;
use App\Infrastructure\CRM\Contact\Persistence\ContactQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class ContactExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, ContactQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new ContactExport($queries->filtered($request->criteria())),
            'contacts.xlsx',
        );
    }
}
