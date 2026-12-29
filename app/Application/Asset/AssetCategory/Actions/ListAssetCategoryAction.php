<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetCategory\Actions;

use App\Application\Asset\AssetCategory\Contracts\AssetCategoryQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListAssetCategoryAction
{
    public function __construct(
        private readonly AssetCategoryQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Asset\AssetCategory\Entities\AssetCategory> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
