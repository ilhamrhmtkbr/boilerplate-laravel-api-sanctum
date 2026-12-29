<?php

declare(strict_types=1);

namespace App\Domain\Finance\BankAccount\Repositories;

use App\Domain\Finance\BankAccount\Entities\BankAccount;
use App\Domain\Finance\BankAccount\Exceptions\BankAccountNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface BankAccountRepositoryInterface
{
    public function findById(int $id): ?BankAccount;

    /** @throws BankAccountNotFoundException */
    public function findOrFail(int $id): BankAccount;

    public function save(BankAccount $entity): BankAccount;

    public function delete(BankAccount $entity): void;
}
