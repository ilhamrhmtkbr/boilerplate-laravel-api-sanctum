<?php

declare(strict_types=1);

namespace App\Application\Sales\SalesReturn\Actions;

use App\Application\Sales\SalesReturn\Contracts\SalesReturnQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListSalesReturnAction
{
    public function __construct(
        private readonly SalesReturnQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Sales\SalesReturn\Entities\SalesReturn> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
