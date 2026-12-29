<?php

declare(strict_types=1);

namespace App\Application\Procurement\PurchaseRequest\Actions;

use App\Application\Procurement\PurchaseRequest\Contracts\PurchaseRequestQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListPurchaseRequestAction
{
    public function __construct(
        private readonly PurchaseRequestQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Procurement\PurchaseRequest\Entities\PurchaseRequest> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
