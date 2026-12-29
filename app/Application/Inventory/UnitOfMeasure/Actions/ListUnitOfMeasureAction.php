<?php

declare(strict_types=1);

namespace App\Application\Inventory\UnitOfMeasure\Actions;

use App\Application\Inventory\UnitOfMeasure\Contracts\UnitOfMeasureQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListUnitOfMeasureAction
{
    public function __construct(
        private readonly UnitOfMeasureQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Inventory\UnitOfMeasure\Entities\UnitOfMeasure> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
