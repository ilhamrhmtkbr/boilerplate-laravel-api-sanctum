<?php

declare(strict_types=1);

namespace App\Application\Sales\SalesOrder\Actions;

use App\Application\Sales\SalesOrder\Contracts\SalesOrderQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListSalesOrderAction
{
    public function __construct(
        private readonly SalesOrderQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Sales\SalesOrder\Entities\SalesOrder> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
