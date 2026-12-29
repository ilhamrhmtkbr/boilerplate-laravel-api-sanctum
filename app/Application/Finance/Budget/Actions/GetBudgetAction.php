<?php

declare(strict_types=1);

namespace App\Application\Finance\Budget\Actions;

use App\Domain\Finance\Budget\Entities\Budget;
use App\Domain\Finance\Budget\Repositories\BudgetRepositoryInterface;

class GetBudgetAction
{
    public function __construct(
        private readonly BudgetRepositoryInterface $repository,
    ) {}

    public function handle(int $id): Budget
    {
        return $this->repository->findOrFail($id);
    }
}
