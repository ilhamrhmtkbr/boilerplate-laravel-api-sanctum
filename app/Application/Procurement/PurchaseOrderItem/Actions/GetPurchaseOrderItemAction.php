<?php

declare(strict_types=1);

namespace App\Application\Procurement\PurchaseOrderItem\Actions;

use App\Domain\Procurement\PurchaseOrderItem\Entities\PurchaseOrderItem;
use App\Domain\Procurement\PurchaseOrderItem\Repositories\PurchaseOrderItemRepositoryInterface;

class GetPurchaseOrderItemAction
{
    public function __construct(
        private readonly PurchaseOrderItemRepositoryInterface $repository,
    ) {}

    public function handle(int $id): PurchaseOrderItem
    {
        return $this->repository->findOrFail($id);
    }
}
