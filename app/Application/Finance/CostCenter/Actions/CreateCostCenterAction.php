<?php

declare(strict_types=1);

namespace App\Application\Finance\CostCenter\Actions;

use App\Application\Finance\CostCenter\DTOs\CostCenterData;
use App\Domain\Finance\CostCenter\Entities\CostCenter;
use App\Domain\Finance\CostCenter\Repositories\CostCenterRepositoryInterface;
use App\Domain\Finance\CostCenter\Services\CostCenterDomainService;

class CreateCostCenterAction
{
    public function __construct(
        private readonly CostCenterRepositoryInterface $repository,
        private readonly CostCenterDomainService $service,
    ) {}

    public function handle(CostCenterData $data): CostCenter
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
        $entity = CostCenter::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
