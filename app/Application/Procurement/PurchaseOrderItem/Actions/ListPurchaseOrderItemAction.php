<?php

declare(strict_types=1);

namespace App\Application\Procurement\PurchaseOrderItem\Actions;

use App\Application\Procurement\PurchaseOrderItem\Contracts\PurchaseOrderItemQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListPurchaseOrderItemAction
{
    public function __construct(
        private readonly PurchaseOrderItemQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Procurement\PurchaseOrderItem\Entities\PurchaseOrderItem> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
