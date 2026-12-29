<?php

declare(strict_types=1);

namespace App\Domain\Finance\CostCenter\Repositories;

use App\Domain\Finance\CostCenter\Entities\CostCenter;
use App\Domain\Finance\CostCenter\Exceptions\CostCenterNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface CostCenterRepositoryInterface
{
    public function findById(int $id): ?CostCenter;

    /** @throws CostCenterNotFoundException */
    public function findOrFail(int $id): CostCenter;

    public function save(CostCenter $entity): CostCenter;

    public function delete(CostCenter $entity): void;
}
