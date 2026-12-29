<?php

declare(strict_types=1);

namespace App\Application\Inventory\Warehouse\Actions;

use App\Domain\Inventory\Warehouse\Entities\Warehouse;
use App\Domain\Inventory\Warehouse\Repositories\WarehouseRepositoryInterface;

class GetWarehouseAction
{
    public function __construct(
        private readonly WarehouseRepositoryInterface $repository,
    ) {}

    public function handle(int $id): Warehouse
    {
        return $this->repository->findOrFail($id);
    }
}
