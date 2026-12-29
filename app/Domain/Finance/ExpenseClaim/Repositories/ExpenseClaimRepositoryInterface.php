<?php

declare(strict_types=1);

namespace App\Domain\Finance\ExpenseClaim\Repositories;

use App\Domain\Finance\ExpenseClaim\Entities\ExpenseClaim;
use App\Domain\Finance\ExpenseClaim\Exceptions\ExpenseClaimNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface ExpenseClaimRepositoryInterface
{
    public function findById(int $id): ?ExpenseClaim;

    /** @throws ExpenseClaimNotFoundException */
    public function findOrFail(int $id): ExpenseClaim;

    public function save(ExpenseClaim $entity): ExpenseClaim;

    public function delete(ExpenseClaim $entity): void;
}
