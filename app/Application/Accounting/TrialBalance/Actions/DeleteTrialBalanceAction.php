<?php

declare(strict_types=1);

namespace App\Application\Accounting\TrialBalance\Actions;

use App\Domain\Accounting\TrialBalance\Repositories\TrialBalanceRepositoryInterface;
use App\Domain\Accounting\TrialBalance\Services\TrialBalanceDomainService;

class DeleteTrialBalanceAction
{
    public function __construct(
        private readonly TrialBalanceRepositoryInterface $repository,
        private readonly TrialBalanceDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
