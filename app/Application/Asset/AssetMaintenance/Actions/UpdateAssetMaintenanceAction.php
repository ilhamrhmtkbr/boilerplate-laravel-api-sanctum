<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetMaintenance\Actions;

use App\Application\Asset\AssetMaintenance\DTOs\AssetMaintenanceData;
use App\Domain\Asset\AssetMaintenance\Entities\AssetMaintenance;
use App\Domain\Asset\AssetMaintenance\Repositories\AssetMaintenanceRepositoryInterface;
use App\Domain\Asset\AssetMaintenance\Services\AssetMaintenanceDomainService;

class UpdateAssetMaintenanceAction
{
    public function __construct(
        private readonly AssetMaintenanceRepositoryInterface $repository,
        private readonly AssetMaintenanceDomainService $service,
    ) {}

    public function handle(int $id, AssetMaintenanceData $data): AssetMaintenance
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
