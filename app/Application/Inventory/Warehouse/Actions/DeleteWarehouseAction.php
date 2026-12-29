<?php

declare(strict_types=1);

namespace App\Application\Inventory\Warehouse\Actions;

use App\Domain\Inventory\Warehouse\Repositories\WarehouseRepositoryInterface;
use App\Domain\Inventory\Warehouse\Services\WarehouseDomainService;

class DeleteWarehouseAction
{
    public function __construct(
        private readonly WarehouseRepositoryInterface $repository,
        private readonly WarehouseDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
