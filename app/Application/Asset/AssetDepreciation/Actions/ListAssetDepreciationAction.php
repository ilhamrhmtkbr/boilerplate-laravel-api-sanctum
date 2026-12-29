<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetDepreciation\Actions;

use App\Application\Asset\AssetDepreciation\Contracts\AssetDepreciationQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListAssetDepreciationAction
{
    public function __construct(
        private readonly AssetDepreciationQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Asset\AssetDepreciation\Entities\AssetDepreciation> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
