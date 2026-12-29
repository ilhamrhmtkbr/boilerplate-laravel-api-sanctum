<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetTransfer\Actions;

use App\Domain\Asset\AssetTransfer\Repositories\AssetTransferRepositoryInterface;
use App\Domain\Asset\AssetTransfer\Services\AssetTransferDomainService;

class DeleteAssetTransferAction
{
    public function __construct(
        private readonly AssetTransferRepositoryInterface $repository,
        private readonly AssetTransferDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
