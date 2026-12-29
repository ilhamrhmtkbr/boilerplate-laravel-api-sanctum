<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetTransfer\Actions;

use App\Domain\Asset\AssetTransfer\Entities\AssetTransfer;
use App\Domain\Asset\AssetTransfer\Repositories\AssetTransferRepositoryInterface;

class GetAssetTransferAction
{
    public function __construct(
        private readonly AssetTransferRepositoryInterface $repository,
    ) {}

    public function handle(int $id): AssetTransfer
    {
        return $this->repository->findOrFail($id);
    }
}
