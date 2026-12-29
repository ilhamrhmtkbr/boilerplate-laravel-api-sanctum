<?php

declare(strict_types=1);

namespace App\Domain\Finance\Budget\Repositories;

use App\Domain\Finance\Budget\Entities\Budget;
use App\Domain\Finance\Budget\Exceptions\BudgetNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface BudgetRepositoryInterface
{
    public function findById(int $id): ?Budget;

    /** @throws BudgetNotFoundException */
    public function findOrFail(int $id): Budget;

    public function save(Budget $entity): Budget;

    public function delete(Budget $entity): void;
}
