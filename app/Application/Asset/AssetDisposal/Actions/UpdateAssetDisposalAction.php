<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetDisposal\Actions;

use App\Application\Asset\AssetDisposal\DTOs\AssetDisposalData;
use App\Domain\Asset\AssetDisposal\Entities\AssetDisposal;
use App\Domain\Asset\AssetDisposal\Repositories\AssetDisposalRepositoryInterface;
use App\Domain\Asset\AssetDisposal\Services\AssetDisposalDomainService;

class UpdateAssetDisposalAction
{
    public function __construct(
        private readonly AssetDisposalRepositoryInterface $repository,
        private readonly AssetDisposalDomainService $service,
    ) {}

    public function handle(int $id, AssetDisposalData $data): AssetDisposal
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
