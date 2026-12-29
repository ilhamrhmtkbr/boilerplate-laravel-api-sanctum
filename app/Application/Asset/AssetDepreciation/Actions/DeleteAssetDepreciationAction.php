<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetDepreciation\Actions;

use App\Domain\Asset\AssetDepreciation\Repositories\AssetDepreciationRepositoryInterface;
use App\Domain\Asset\AssetDepreciation\Services\AssetDepreciationDomainService;

class DeleteAssetDepreciationAction
{
    public function __construct(
        private readonly AssetDepreciationRepositoryInterface $repository,
        private readonly AssetDepreciationDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
