<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetMaintenance\Actions;

use App\Application\Asset\AssetMaintenance\Contracts\AssetMaintenanceQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListAssetMaintenanceAction
{
    public function __construct(
        private readonly AssetMaintenanceQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Asset\AssetMaintenance\Entities\AssetMaintenance> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
