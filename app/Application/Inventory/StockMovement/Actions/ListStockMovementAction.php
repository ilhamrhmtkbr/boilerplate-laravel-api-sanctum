<?php

declare(strict_types=1);

namespace App\Application\Inventory\StockMovement\Actions;

use App\Application\Inventory\StockMovement\Contracts\StockMovementQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListStockMovementAction
{
    public function __construct(
        private readonly StockMovementQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Inventory\StockMovement\Entities\StockMovement> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
