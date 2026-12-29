<?php

declare(strict_types=1);

namespace App\Application\Sales\SalesOrderItem\Actions;

use App\Application\Sales\SalesOrderItem\Contracts\SalesOrderItemQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListSalesOrderItemAction
{
    public function __construct(
        private readonly SalesOrderItemQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Sales\SalesOrderItem\Entities\SalesOrderItem> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
