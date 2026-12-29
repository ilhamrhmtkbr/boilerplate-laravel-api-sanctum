<?php

declare(strict_types=1);

namespace App\Application\Inventory\StockAdjustment\Actions;

use App\Application\Inventory\StockAdjustment\DTOs\StockAdjustmentData;
use App\Domain\Inventory\StockAdjustment\Entities\StockAdjustment;
use App\Domain\Inventory\StockAdjustment\Repositories\StockAdjustmentRepositoryInterface;
use App\Domain\Inventory\StockAdjustment\Services\StockAdjustmentDomainService;

class CreateStockAdjustmentAction
{
    public function __construct(
        private readonly StockAdjustmentRepositoryInterface $repository,
        private readonly StockAdjustmentDomainService $service,
    ) {}

    public function handle(StockAdjustmentData $data): StockAdjustment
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
        $entity = StockAdjustment::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
