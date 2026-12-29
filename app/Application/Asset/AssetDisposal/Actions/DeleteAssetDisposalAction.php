<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetDisposal\Actions;

use App\Domain\Asset\AssetDisposal\Repositories\AssetDisposalRepositoryInterface;
use App\Domain\Asset\AssetDisposal\Services\AssetDisposalDomainService;

class DeleteAssetDisposalAction
{
    public function __construct(
        private readonly AssetDisposalRepositoryInterface $repository,
        private readonly AssetDisposalDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
