<?php

declare(strict_types=1);

namespace App\Domain\Inventory\Warehouse\Repositories;

use App\Domain\Inventory\Warehouse\Entities\Warehouse;
use App\Domain\Inventory\Warehouse\Exceptions\WarehouseNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface WarehouseRepositoryInterface
{
    public function findById(int $id): ?Warehouse;

    /** @throws WarehouseNotFoundException */
    public function findOrFail(int $id): Warehouse;

    public function save(Warehouse $entity): Warehouse;

    public function delete(Warehouse $entity): void;
}
