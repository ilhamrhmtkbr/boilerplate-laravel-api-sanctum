<?php

declare(strict_types=1);

namespace App\Application\Accounting\ClosingEntry\Actions;

use App\Application\Accounting\ClosingEntry\DTOs\ClosingEntryData;
use App\Domain\Accounting\ClosingEntry\Entities\ClosingEntry;
use App\Domain\Accounting\ClosingEntry\Repositories\ClosingEntryRepositoryInterface;
use App\Domain\Accounting\ClosingEntry\Services\ClosingEntryDomainService;

class CreateClosingEntryAction
{
    public function __construct(
        private readonly ClosingEntryRepositoryInterface $repository,
        private readonly ClosingEntryDomainService $service,
    ) {}

    public function handle(ClosingEntryData $data): ClosingEntry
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
        $entity = ClosingEntry::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
