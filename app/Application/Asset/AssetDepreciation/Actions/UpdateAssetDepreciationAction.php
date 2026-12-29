<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetDepreciation\Actions;

use App\Application\Asset\AssetDepreciation\DTOs\AssetDepreciationData;
use App\Domain\Asset\AssetDepreciation\Entities\AssetDepreciation;
use App\Domain\Asset\AssetDepreciation\Repositories\AssetDepreciationRepositoryInterface;
use App\Domain\Asset\AssetDepreciation\Services\AssetDepreciationDomainService;

class UpdateAssetDepreciationAction
{
    public function __construct(
        private readonly AssetDepreciationRepositoryInterface $repository,
        private readonly AssetDepreciationDomainService $service,
    ) {}

    public function handle(int $id, AssetDepreciationData $data): AssetDepreciation
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
