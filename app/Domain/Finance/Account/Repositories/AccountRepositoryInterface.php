<?php

declare(strict_types=1);

namespace App\Domain\Finance\Account\Repositories;

use App\Domain\Finance\Account\Entities\Account;
use App\Domain\Finance\Account\Exceptions\AccountNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface AccountRepositoryInterface
{
    public function findById(int $id): ?Account;

    /** @throws AccountNotFoundException */
    public function findOrFail(int $id): Account;

    public function save(Account $entity): Account;

    public function delete(Account $entity): void;
}
