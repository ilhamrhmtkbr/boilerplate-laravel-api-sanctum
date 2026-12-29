<?php

declare(strict_types=1);

namespace App\Application\Procurement\PurchaseOrder\Actions;

use App\Domain\Procurement\PurchaseOrder\Repositories\PurchaseOrderRepositoryInterface;
use App\Domain\Procurement\PurchaseOrder\Services\PurchaseOrderDomainService;

class DeletePurchaseOrderAction
{
    public function __construct(
        private readonly PurchaseOrderRepositoryInterface $repository,
        private readonly PurchaseOrderDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
