<?php

declare(strict_types=1);

namespace App\Application\Procurement\PurchaseOrderItem\Actions;

use App\Application\Procurement\PurchaseOrderItem\DTOs\PurchaseOrderItemData;
use App\Domain\Procurement\PurchaseOrderItem\Entities\PurchaseOrderItem;
use App\Domain\Procurement\PurchaseOrderItem\Repositories\PurchaseOrderItemRepositoryInterface;
use App\Domain\Procurement\PurchaseOrderItem\Services\PurchaseOrderItemDomainService;

class UpdatePurchaseOrderItemAction
{
    public function __construct(
        private readonly PurchaseOrderItemRepositoryInterface $repository,
        private readonly PurchaseOrderItemDomainService $service,
    ) {}

    public function handle(int $id, PurchaseOrderItemData $data): PurchaseOrderItem
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
