<?php

declare(strict_types=1);

namespace App\Application\Inventory\StockOpname\Actions;

use App\Application\Inventory\StockOpname\DTOs\StockOpnameData;
use App\Domain\Inventory\StockOpname\Entities\StockOpname;
use App\Domain\Inventory\StockOpname\Repositories\StockOpnameRepositoryInterface;
use App\Domain\Inventory\StockOpname\Services\StockOpnameDomainService;

class CreateStockOpnameAction
{
    public function __construct(
        private readonly StockOpnameRepositoryInterface $repository,
        private readonly StockOpnameDomainService $service,
    ) {}

    public function handle(StockOpnameData $data): StockOpname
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
        $entity = StockOpname::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
