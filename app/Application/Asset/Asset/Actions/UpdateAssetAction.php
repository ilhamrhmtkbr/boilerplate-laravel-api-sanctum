<?php

declare(strict_types=1);

namespace App\Application\Asset\Asset\Actions;

use App\Application\Asset\Asset\DTOs\AssetData;
use App\Domain\Asset\Asset\Entities\Asset;
use App\Domain\Asset\Asset\Repositories\AssetRepositoryInterface;
use App\Domain\Asset\Asset\Services\AssetDomainService;

class UpdateAssetAction
{
    public function __construct(
        private readonly AssetRepositoryInterface $repository,
        private readonly AssetDomainService $service,
    ) {}

    public function handle(int $id, AssetData $data): Asset
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
