<?php

declare(strict_types=1);

namespace App\Domain\Inventory\StockMovement\Repositories;

use App\Domain\Inventory\StockMovement\Entities\StockMovement;
use App\Domain\Inventory\StockMovement\Exceptions\StockMovementNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface StockMovementRepositoryInterface
{
    public function findById(int $id): ?StockMovement;

    /** @throws StockMovementNotFoundException */
    public function findOrFail(int $id): StockMovement;

    public function save(StockMovement $entity): StockMovement;

    public function delete(StockMovement $entity): void;
}
