<?php

declare(strict_types=1);

namespace App\Application\Finance\Budget\Actions;

use App\Domain\Finance\Budget\Repositories\BudgetRepositoryInterface;
use App\Domain\Finance\Budget\Services\BudgetDomainService;

class DeleteBudgetAction
{
    public function __construct(
        private readonly BudgetRepositoryInterface $repository,
        private readonly BudgetDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
