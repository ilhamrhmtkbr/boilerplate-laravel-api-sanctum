<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetMaintenance\Actions;

use App\Application\Asset\AssetMaintenance\DTOs\AssetMaintenanceData;
use App\Domain\Asset\AssetMaintenance\Entities\AssetMaintenance;
use App\Domain\Asset\AssetMaintenance\Repositories\AssetMaintenanceRepositoryInterface;
use App\Domain\Asset\AssetMaintenance\Services\AssetMaintenanceDomainService;

class CreateAssetMaintenanceAction
{
    public function __construct(
        private readonly AssetMaintenanceRepositoryInterface $repository,
        private readonly AssetMaintenanceDomainService $service,
    ) {}

    public function handle(AssetMaintenanceData $data): AssetMaintenance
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
        $entity = AssetMaintenance::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
