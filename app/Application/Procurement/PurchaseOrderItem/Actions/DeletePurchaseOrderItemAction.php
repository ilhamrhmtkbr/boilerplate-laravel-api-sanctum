<?php

declare(strict_types=1);

namespace App\Application\Procurement\PurchaseOrderItem\Actions;

use App\Domain\Procurement\PurchaseOrderItem\Repositories\PurchaseOrderItemRepositoryInterface;
use App\Domain\Procurement\PurchaseOrderItem\Services\PurchaseOrderItemDomainService;

class DeletePurchaseOrderItemAction
{
    public function __construct(
        private readonly PurchaseOrderItemRepositoryInterface $repository,
        private readonly PurchaseOrderItemDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
