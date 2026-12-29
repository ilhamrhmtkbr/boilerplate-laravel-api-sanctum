<?php

declare(strict_types=1);

namespace App\Domain\Inventory\StockOpname\Repositories;

use App\Domain\Inventory\StockOpname\Entities\StockOpname;
use App\Domain\Inventory\StockOpname\Exceptions\StockOpnameNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface StockOpnameRepositoryInterface
{
    public function findById(int $id): ?StockOpname;

    /** @throws StockOpnameNotFoundException */
    public function findOrFail(int $id): StockOpname;

    public function save(StockOpname $entity): StockOpname;

    public function delete(StockOpname $entity): void;
}
