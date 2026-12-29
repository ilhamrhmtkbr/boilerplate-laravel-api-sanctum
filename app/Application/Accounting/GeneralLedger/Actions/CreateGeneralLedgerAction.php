<?php

declare(strict_types=1);

namespace App\Application\Accounting\GeneralLedger\Actions;

use App\Application\Accounting\GeneralLedger\DTOs\GeneralLedgerData;
use App\Domain\Accounting\GeneralLedger\Entities\GeneralLedger;
use App\Domain\Accounting\GeneralLedger\Repositories\GeneralLedgerRepositoryInterface;
use App\Domain\Accounting\GeneralLedger\Services\GeneralLedgerDomainService;

class CreateGeneralLedgerAction
{
    public function __construct(
        private readonly GeneralLedgerRepositoryInterface $repository,
        private readonly GeneralLedgerDomainService $service,
    ) {}

    public function handle(GeneralLedgerData $data): GeneralLedger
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
        $entity = GeneralLedger::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
