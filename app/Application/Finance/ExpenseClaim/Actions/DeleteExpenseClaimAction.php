<?php

declare(strict_types=1);

namespace App\Application\Finance\ExpenseClaim\Actions;

use App\Domain\Finance\ExpenseClaim\Repositories\ExpenseClaimRepositoryInterface;
use App\Domain\Finance\ExpenseClaim\Services\ExpenseClaimDomainService;

class DeleteExpenseClaimAction
{
    public function __construct(
        private readonly ExpenseClaimRepositoryInterface $repository,
        private readonly ExpenseClaimDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
