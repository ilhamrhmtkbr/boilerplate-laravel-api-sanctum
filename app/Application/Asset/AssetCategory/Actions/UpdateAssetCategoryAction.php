<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetCategory\Actions;

use App\Application\Asset\AssetCategory\DTOs\AssetCategoryData;
use App\Domain\Asset\AssetCategory\Entities\AssetCategory;
use App\Domain\Asset\AssetCategory\Repositories\AssetCategoryRepositoryInterface;
use App\Domain\Asset\AssetCategory\Services\AssetCategoryDomainService;

class UpdateAssetCategoryAction
{
    public function __construct(
        private readonly AssetCategoryRepositoryInterface $repository,
        private readonly AssetCategoryDomainService $service,
    ) {}

    public function handle(int $id, AssetCategoryData $data): AssetCategory
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
