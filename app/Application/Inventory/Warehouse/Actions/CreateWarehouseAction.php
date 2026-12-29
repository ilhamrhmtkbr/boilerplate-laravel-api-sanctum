<?php

declare(strict_types=1);

namespace App\Application\Inventory\Warehouse\Actions;

use App\Application\Inventory\Warehouse\DTOs\WarehouseData;
use App\Domain\Inventory\Warehouse\Entities\Warehouse;
use App\Domain\Inventory\Warehouse\Repositories\WarehouseRepositoryInterface;
use App\Domain\Inventory\Warehouse\Services\WarehouseDomainService;

class CreateWarehouseAction
{
    public function __construct(
        private readonly WarehouseRepositoryInterface $repository,
        private readonly WarehouseDomainService $service,
    ) {}

    public function handle(WarehouseData $data): Warehouse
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
        $entity = Warehouse::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
