<?php

declare(strict_types=1);

namespace App\Application\Finance\BankAccount\Actions;

use App\Domain\Finance\BankAccount\Entities\BankAccount;
use App\Domain\Finance\BankAccount\Repositories\BankAccountRepositoryInterface;

class GetBankAccountAction
{
    public function __construct(
        private readonly BankAccountRepositoryInterface $repository,
    ) {}

    public function handle(int $id): BankAccount
    {
        return $this->repository->findOrFail($id);
    }
}
