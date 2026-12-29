<?php

declare(strict_types=1);

namespace App\Application\Finance\Account\Actions;

use App\Domain\Finance\Account\Entities\Account;
use App\Domain\Finance\Account\Repositories\AccountRepositoryInterface;

class GetAccountAction
{
    public function __construct(
        private readonly AccountRepositoryInterface $repository,
    ) {}

    public function handle(int $id): Account
    {
        return $this->repository->findOrFail($id);
    }
}
