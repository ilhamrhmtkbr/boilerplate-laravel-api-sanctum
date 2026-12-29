<?php

declare(strict_types=1);

namespace App\Application\Finance\CostCenter\Actions;

use App\Application\Finance\CostCenter\Contracts\CostCenterQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListCostCenterAction
{
    public function __construct(
        private readonly CostCenterQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Finance\CostCenter\Entities\CostCenter> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
