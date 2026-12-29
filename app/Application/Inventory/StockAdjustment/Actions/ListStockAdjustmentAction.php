<?php

declare(strict_types=1);

namespace App\Application\Inventory\StockAdjustment\Actions;

use App\Application\Inventory\StockAdjustment\Contracts\StockAdjustmentQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListStockAdjustmentAction
{
    public function __construct(
        private readonly StockAdjustmentQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Inventory\StockAdjustment\Entities\StockAdjustment> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
