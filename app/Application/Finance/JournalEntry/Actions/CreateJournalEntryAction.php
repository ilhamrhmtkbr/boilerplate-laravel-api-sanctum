<?php

declare(strict_types=1);

namespace App\Application\Finance\JournalEntry\Actions;

use App\Application\Finance\JournalEntry\DTOs\JournalEntryData;
use App\Domain\Finance\JournalEntry\Entities\JournalEntry;
use App\Domain\Finance\JournalEntry\Repositories\JournalEntryRepositoryInterface;
use App\Domain\Finance\JournalEntry\Services\JournalEntryDomainService;

class CreateJournalEntryAction
{
    public function __construct(
        private readonly JournalEntryRepositoryInterface $repository,
        private readonly JournalEntryDomainService $service,
    ) {}

    public function handle(JournalEntryData $data): JournalEntry
    {
        // CRUD satu tabel tidak butuh transaksi. Kalau nanti Action ini menulis ke
        // beberapa tabel, bungkus supaya semuanya tersimpan atau batal bersama:
        //
        //   return DB::transaction(function () use ($data) {
        //       $header = $this->repository->save(...);   // tabel 1
        //       $this->details->saveFor($header, ...);    // tabel 2
        //       return $header;
        //   });
        //
        // (tambahkan: use Illuminate\Support\Facades\DB;)
        $entity = JournalEntry::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
