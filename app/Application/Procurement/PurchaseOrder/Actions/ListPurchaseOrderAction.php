<?php

declare(strict_types=1);

namespace App\Application\Procurement\PurchaseOrder\Actions;

use App\Application\Procurement\PurchaseOrder\Contracts\PurchaseOrderQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListPurchaseOrderAction
{
    public function __construct(
        private readonly PurchaseOrderQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Procurement\PurchaseOrder\Entities\PurchaseOrder> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
