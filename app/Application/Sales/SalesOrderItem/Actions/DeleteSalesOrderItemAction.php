<?php

declare(strict_types=1);

namespace App\Application\Sales\SalesOrderItem\Actions;

use App\Domain\Sales\SalesOrderItem\Repositories\SalesOrderItemRepositoryInterface;
use App\Domain\Sales\SalesOrderItem\Services\SalesOrderItemDomainService;

class DeleteSalesOrderItemAction
{
    public function __construct(
        private readonly SalesOrderItemRepositoryInterface $repository,
        private readonly SalesOrderItemDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
