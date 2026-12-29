<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetMaintenance\Actions;

use App\Domain\Asset\AssetMaintenance\Repositories\AssetMaintenanceRepositoryInterface;
use App\Domain\Asset\AssetMaintenance\Services\AssetMaintenanceDomainService;

class DeleteAssetMaintenanceAction
{
    public function __construct(
        private readonly AssetMaintenanceRepositoryInterface $repository,
        private readonly AssetMaintenanceDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
