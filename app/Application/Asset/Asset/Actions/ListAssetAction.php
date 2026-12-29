<?php

declare(strict_types=1);

namespace App\Application\Asset\Asset\Actions;

use App\Application\Asset\Asset\Contracts\AssetQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListAssetAction
{
    public function __construct(
        private readonly AssetQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Asset\Asset\Entities\Asset> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
