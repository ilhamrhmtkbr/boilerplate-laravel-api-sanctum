<?php

declare(strict_types=1);

namespace App\Application\Inventory\StockOpname\Actions;

use App\Application\Inventory\StockOpname\Contracts\StockOpnameQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListStockOpnameAction
{
    public function __construct(
        private readonly StockOpnameQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Inventory\StockOpname\Entities\StockOpname> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
