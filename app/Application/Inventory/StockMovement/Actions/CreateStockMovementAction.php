<?php

declare(strict_types=1);

namespace App\Application\Inventory\StockMovement\Actions;

use App\Application\Inventory\StockMovement\DTOs\StockMovementData;
use App\Domain\Inventory\StockMovement\Entities\StockMovement;
use App\Domain\Inventory\StockMovement\Repositories\StockMovementRepositoryInterface;
use App\Domain\Inventory\StockMovement\Services\StockMovementDomainService;

class CreateStockMovementAction
{
    public function __construct(
        private readonly StockMovementRepositoryInterface $repository,
        private readonly StockMovementDomainService $service,
    ) {}

    public function handle(StockMovementData $data): StockMovement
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
        $entity = StockMovement::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
