<?php

declare(strict_types=1);

namespace App\Application\Procurement\PurchaseOrder\Actions;

use App\Application\Procurement\PurchaseOrder\DTOs\PurchaseOrderData;
use App\Domain\Procurement\PurchaseOrder\Entities\PurchaseOrder;
use App\Domain\Procurement\PurchaseOrder\Repositories\PurchaseOrderRepositoryInterface;
use App\Domain\Procurement\PurchaseOrder\Services\PurchaseOrderDomainService;

class UpdatePurchaseOrderAction
{
    public function __construct(
        private readonly PurchaseOrderRepositoryInterface $repository,
        private readonly PurchaseOrderDomainService $service,
    ) {}

    public function handle(int $id, PurchaseOrderData $data): PurchaseOrder
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
