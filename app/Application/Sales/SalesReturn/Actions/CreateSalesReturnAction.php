<?php

declare(strict_types=1);

namespace App\Application\Sales\SalesReturn\Actions;

use App\Application\Sales\SalesReturn\DTOs\SalesReturnData;
use App\Domain\Sales\SalesReturn\Entities\SalesReturn;
use App\Domain\Sales\SalesReturn\Repositories\SalesReturnRepositoryInterface;
use App\Domain\Sales\SalesReturn\Services\SalesReturnDomainService;

class CreateSalesReturnAction
{
    public function __construct(
        private readonly SalesReturnRepositoryInterface $repository,
        private readonly SalesReturnDomainService $service,
    ) {}

    public function handle(SalesReturnData $data): SalesReturn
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
        $entity = SalesReturn::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
