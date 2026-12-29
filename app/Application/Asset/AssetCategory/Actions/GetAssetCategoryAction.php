<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetCategory\Actions;

use App\Domain\Asset\AssetCategory\Entities\AssetCategory;
use App\Domain\Asset\AssetCategory\Repositories\AssetCategoryRepositoryInterface;

class GetAssetCategoryAction
{
    public function __construct(
        private readonly AssetCategoryRepositoryInterface $repository,
    ) {}

    public function handle(int $id): AssetCategory
    {
        return $this->repository->findOrFail($id);
    }
}
