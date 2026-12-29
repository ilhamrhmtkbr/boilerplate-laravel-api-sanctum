<?php

declare(strict_types=1);

namespace App\Application\Finance\TaxRate\Actions;

use App\Application\Finance\TaxRate\DTOs\TaxRateData;
use App\Domain\Finance\TaxRate\Entities\TaxRate;
use App\Domain\Finance\TaxRate\Repositories\TaxRateRepositoryInterface;
use App\Domain\Finance\TaxRate\Services\TaxRateDomainService;

class CreateTaxRateAction
{
    public function __construct(
        private readonly TaxRateRepositoryInterface $repository,
        private readonly TaxRateDomainService $service,
    ) {}

    public function handle(TaxRateData $data): TaxRate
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
        $entity = TaxRate::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
