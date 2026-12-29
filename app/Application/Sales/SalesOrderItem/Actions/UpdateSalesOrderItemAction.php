<?php

declare(strict_types=1);

namespace App\Application\Sales\SalesOrderItem\Actions;

use App\Application\Sales\SalesOrderItem\DTOs\SalesOrderItemData;
use App\Domain\Sales\SalesOrderItem\Entities\SalesOrderItem;
use App\Domain\Sales\SalesOrderItem\Repositories\SalesOrderItemRepositoryInterface;
use App\Domain\Sales\SalesOrderItem\Services\SalesOrderItemDomainService;

class UpdateSalesOrderItemAction
{
    public function __construct(
        private readonly SalesOrderItemRepositoryInterface $repository,
        private readonly SalesOrderItemDomainService $service,
    ) {}

    public function handle(int $id, SalesOrderItemData $data): SalesOrderItem
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
