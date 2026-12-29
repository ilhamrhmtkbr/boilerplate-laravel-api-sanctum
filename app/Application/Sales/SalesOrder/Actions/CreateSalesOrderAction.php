<?php

declare(strict_types=1);

namespace App\Application\Sales\SalesOrder\Actions;

use App\Application\Sales\SalesOrder\DTOs\SalesOrderData;
use App\Domain\Sales\SalesOrder\Entities\SalesOrder;
use App\Domain\Sales\SalesOrder\Repositories\SalesOrderRepositoryInterface;
use App\Domain\Sales\SalesOrder\Services\SalesOrderDomainService;

class CreateSalesOrderAction
{
    public function __construct(
        private readonly SalesOrderRepositoryInterface $repository,
        private readonly SalesOrderDomainService $service,
    ) {}

    public function handle(SalesOrderData $data): SalesOrder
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
        $entity = SalesOrder::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
