<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetDisposal\Actions;

use App\Application\Asset\AssetDisposal\Contracts\AssetDisposalQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListAssetDisposalAction
{
    public function __construct(
        private readonly AssetDisposalQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Asset\AssetDisposal\Entities\AssetDisposal> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
