<?php

declare(strict_types=1);

namespace App\Application\Procurement\PurchaseOrder\Actions;

use App\Domain\Procurement\PurchaseOrder\Entities\PurchaseOrder;
use App\Domain\Procurement\PurchaseOrder\Repositories\PurchaseOrderRepositoryInterface;

class GetPurchaseOrderAction
{
    public function __construct(
        private readonly PurchaseOrderRepositoryInterface $repository,
    ) {}

    public function handle(int $id): PurchaseOrder
    {
        return $this->repository->findOrFail($id);
    }
}
