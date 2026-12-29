<?php

declare(strict_types=1);

namespace App\Application\Inventory\UnitOfMeasure\Actions;

use App\Application\Inventory\UnitOfMeasure\DTOs\UnitOfMeasureData;
use App\Domain\Inventory\UnitOfMeasure\Entities\UnitOfMeasure;
use App\Domain\Inventory\UnitOfMeasure\Repositories\UnitOfMeasureRepositoryInterface;
use App\Domain\Inventory\UnitOfMeasure\Services\UnitOfMeasureDomainService;

class CreateUnitOfMeasureAction
{
    public function __construct(
        private readonly UnitOfMeasureRepositoryInterface $repository,
        private readonly UnitOfMeasureDomainService $service,
    ) {}

    public function handle(UnitOfMeasureData $data): UnitOfMeasure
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
        $entity = UnitOfMeasure::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
