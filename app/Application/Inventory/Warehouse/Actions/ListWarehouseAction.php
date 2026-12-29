<?php

declare(strict_types=1);

namespace App\Application\Inventory\Warehouse\Actions;

use App\Application\Inventory\Warehouse\Contracts\WarehouseQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListWarehouseAction
{
    public function __construct(
        private readonly WarehouseQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Inventory\Warehouse\Entities\Warehouse> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
