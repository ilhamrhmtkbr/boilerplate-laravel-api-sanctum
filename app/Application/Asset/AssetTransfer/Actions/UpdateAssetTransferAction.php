<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetTransfer\Actions;

use App\Application\Asset\AssetTransfer\DTOs\AssetTransferData;
use App\Domain\Asset\AssetTransfer\Entities\AssetTransfer;
use App\Domain\Asset\AssetTransfer\Repositories\AssetTransferRepositoryInterface;
use App\Domain\Asset\AssetTransfer\Services\AssetTransferDomainService;

class UpdateAssetTransferAction
{
    public function __construct(
        private readonly AssetTransferRepositoryInterface $repository,
        private readonly AssetTransferDomainService $service,
    ) {}

    public function handle(int $id, AssetTransferData $data): AssetTransfer
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
