<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetDepreciation\Actions;

use App\Domain\Asset\AssetDepreciation\Entities\AssetDepreciation;
use App\Domain\Asset\AssetDepreciation\Repositories\AssetDepreciationRepositoryInterface;

class GetAssetDepreciationAction
{
    public function __construct(
        private readonly AssetDepreciationRepositoryInterface $repository,
    ) {}

    public function handle(int $id): AssetDepreciation
    {
        return $this->repository->findOrFail($id);
    }
}
