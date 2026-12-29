<?php

declare(strict_types=1);

namespace App\Application\Asset\Asset\Actions;

use App\Domain\Asset\Asset\Entities\Asset;
use App\Domain\Asset\Asset\Repositories\AssetRepositoryInterface;

class GetAssetAction
{
    public function __construct(
        private readonly AssetRepositoryInterface $repository,
    ) {}

    public function handle(int $id): Asset
    {
        return $this->repository->findOrFail($id);
    }
}
