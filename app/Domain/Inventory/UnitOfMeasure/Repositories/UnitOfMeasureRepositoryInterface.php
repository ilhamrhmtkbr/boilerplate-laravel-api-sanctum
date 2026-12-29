<?php

declare(strict_types=1);

namespace App\Domain\Inventory\UnitOfMeasure\Repositories;

use App\Domain\Inventory\UnitOfMeasure\Entities\UnitOfMeasure;
use App\Domain\Inventory\UnitOfMeasure\Exceptions\UnitOfMeasureNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface UnitOfMeasureRepositoryInterface
{
    public function findById(int $id): ?UnitOfMeasure;

    /** @throws UnitOfMeasureNotFoundException */
    public function findOrFail(int $id): UnitOfMeasure;

    public function save(UnitOfMeasure $entity): UnitOfMeasure;

    public function delete(UnitOfMeasure $entity): void;
}
