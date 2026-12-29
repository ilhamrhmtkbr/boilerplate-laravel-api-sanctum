<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetDisposal\Actions;

use App\Domain\Asset\AssetDisposal\Entities\AssetDisposal;
use App\Domain\Asset\AssetDisposal\Repositories\AssetDisposalRepositoryInterface;

class GetAssetDisposalAction
{
    public function __construct(
        private readonly AssetDisposalRepositoryInterface $repository,
    ) {}

    public function handle(int $id): AssetDisposal
    {
        return $this->repository->findOrFail($id);
    }
}
