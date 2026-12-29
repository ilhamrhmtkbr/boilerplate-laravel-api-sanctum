<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetMaintenance\Actions;

use App\Domain\Asset\AssetMaintenance\Entities\AssetMaintenance;
use App\Domain\Asset\AssetMaintenance\Repositories\AssetMaintenanceRepositoryInterface;

class GetAssetMaintenanceAction
{
    public function __construct(
        private readonly AssetMaintenanceRepositoryInterface $repository,
    ) {}

    public function handle(int $id): AssetMaintenance
    {
        return $this->repository->findOrFail($id);
    }
}
