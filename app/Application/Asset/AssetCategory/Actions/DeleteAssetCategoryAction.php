<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetCategory\Actions;

use App\Domain\Asset\AssetCategory\Repositories\AssetCategoryRepositoryInterface;
use App\Domain\Asset\AssetCategory\Services\AssetCategoryDomainService;

class DeleteAssetCategoryAction
{
    public function __construct(
        private readonly AssetCategoryRepositoryInterface $repository,
        private readonly AssetCategoryDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
