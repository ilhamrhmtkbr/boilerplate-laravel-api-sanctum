<?php

declare(strict_types=1);

namespace App\Application\Sales\SalesOrderItem\Actions;

use App\Application\Sales\SalesOrderItem\DTOs\SalesOrderItemData;
use App\Domain\Sales\SalesOrderItem\Entities\SalesOrderItem;
use App\Domain\Sales\SalesOrderItem\Repositories\SalesOrderItemRepositoryInterface;
use App\Domain\Sales\SalesOrderItem\Services\SalesOrderItemDomainService;

class CreateSalesOrderItemAction
{
    public function __construct(
        private readonly SalesOrderItemRepositoryInterface $repository,
        private readonly SalesOrderItemDomainService $service,
    ) {}

    public function handle(SalesOrderItemData $data): SalesOrderItem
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
        $entity = SalesOrderItem::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
