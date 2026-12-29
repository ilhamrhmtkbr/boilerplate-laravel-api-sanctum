<?php

declare(strict_types=1);

namespace App\Application\Asset\Asset\Actions;

use App\Domain\Asset\Asset\Repositories\AssetRepositoryInterface;
use App\Domain\Asset\Asset\Services\AssetDomainService;

class DeleteAssetAction
{
    public function __construct(
        private readonly AssetRepositoryInterface $repository,
        private readonly AssetDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
