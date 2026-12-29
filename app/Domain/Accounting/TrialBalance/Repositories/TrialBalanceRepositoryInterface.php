<?php

declare(strict_types=1);

namespace App\Domain\Accounting\TrialBalance\Repositories;

use App\Domain\Accounting\TrialBalance\Entities\TrialBalance;
use App\Domain\Accounting\TrialBalance\Exceptions\TrialBalanceNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface TrialBalanceRepositoryInterface
{
    public function findById(int $id): ?TrialBalance;

    /** @throws TrialBalanceNotFoundException */
    public function findOrFail(int $id): TrialBalance;

    public function save(TrialBalance $entity): TrialBalance;

    public function delete(TrialBalance $entity): void;
}
