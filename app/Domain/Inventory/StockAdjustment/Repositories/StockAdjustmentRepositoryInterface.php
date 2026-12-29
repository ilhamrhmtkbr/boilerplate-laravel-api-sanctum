<?php

declare(strict_types=1);

namespace App\Domain\Inventory\StockAdjustment\Repositories;

use App\Domain\Inventory\StockAdjustment\Entities\StockAdjustment;
use App\Domain\Inventory\StockAdjustment\Exceptions\StockAdjustmentNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface StockAdjustmentRepositoryInterface
{
    public function findById(int $id): ?StockAdjustment;

    /** @throws StockAdjustmentNotFoundException */
    public function findOrFail(int $id): StockAdjustment;

    public function save(StockAdjustment $entity): StockAdjustment;

    public function delete(StockAdjustment $entity): void;
}
