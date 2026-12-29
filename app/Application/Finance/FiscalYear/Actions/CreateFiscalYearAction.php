<?php

declare(strict_types=1);

namespace App\Application\Finance\FiscalYear\Actions;

use App\Application\Finance\FiscalYear\DTOs\FiscalYearData;
use App\Domain\Finance\FiscalYear\Entities\FiscalYear;
use App\Domain\Finance\FiscalYear\Repositories\FiscalYearRepositoryInterface;
use App\Domain\Finance\FiscalYear\Services\FiscalYearDomainService;

class CreateFiscalYearAction
{
    public function __construct(
        private readonly FiscalYearRepositoryInterface $repository,
        private readonly FiscalYearDomainService $service,
    ) {}

    public function handle(FiscalYearData $data): FiscalYear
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
        $entity = FiscalYear::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
