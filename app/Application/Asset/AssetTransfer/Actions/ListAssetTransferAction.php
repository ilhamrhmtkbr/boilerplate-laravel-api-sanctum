<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetTransfer\Actions;

use App\Application\Asset\AssetTransfer\Contracts\AssetTransferQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListAssetTransferAction
{
    public function __construct(
        private readonly AssetTransferQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Asset\AssetTransfer\Entities\AssetTransfer> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
