<?php

declare(strict_types=1);

namespace App\Application\Finance\ExpenseClaim\Actions;

use App\Domain\Finance\ExpenseClaim\Entities\ExpenseClaim;
use App\Domain\Finance\ExpenseClaim\Repositories\ExpenseClaimRepositoryInterface;

class GetExpenseClaimAction
{
    public function __construct(
        private readonly ExpenseClaimRepositoryInterface $repository,
    ) {}

    public function handle(int $id): ExpenseClaim
    {
        return $this->repository->findOrFail($id);
    }
}
