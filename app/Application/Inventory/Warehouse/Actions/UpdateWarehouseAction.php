<?php

declare(strict_types=1);

namespace App\Application\Inventory\Warehouse\Actions;

use App\Application\Inventory\Warehouse\DTOs\WarehouseData;
use App\Domain\Inventory\Warehouse\Entities\Warehouse;
use App\Domain\Inventory\Warehouse\Repositories\WarehouseRepositoryInterface;
use App\Domain\Inventory\Warehouse\Services\WarehouseDomainService;

class UpdateWarehouseAction
{
    public function __construct(
        private readonly WarehouseRepositoryInterface $repository,
        private readonly WarehouseDomainService $service,
    ) {}

    public function handle(int $id, WarehouseData $data): Warehouse
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
