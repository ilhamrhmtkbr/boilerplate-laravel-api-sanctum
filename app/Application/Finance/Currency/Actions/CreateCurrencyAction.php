<?php

declare(strict_types=1);

namespace App\Application\Finance\Currency\Actions;

use App\Application\Finance\Currency\DTOs\CurrencyData;
use App\Domain\Finance\Currency\Entities\Currency;
use App\Domain\Finance\Currency\Repositories\CurrencyRepositoryInterface;
use App\Domain\Finance\Currency\Services\CurrencyDomainService;

class CreateCurrencyAction
{
    public function __construct(
        private readonly CurrencyRepositoryInterface $repository,
        private readonly CurrencyDomainService $service,
    ) {}

    public function handle(CurrencyData $data): Currency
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
        $entity = Currency::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
