<?php

declare(strict_types=1);

namespace App\Application\Procurement\PurchaseReturn\Actions;

use App\Application\Procurement\PurchaseReturn\Contracts\PurchaseReturnQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListPurchaseReturnAction
{
    public function __construct(
        private readonly PurchaseReturnQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Procurement\PurchaseReturn\Entities\PurchaseReturn> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
