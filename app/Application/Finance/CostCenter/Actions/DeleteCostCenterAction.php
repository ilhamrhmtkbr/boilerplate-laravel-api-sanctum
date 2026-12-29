<?php

declare(strict_types=1);

namespace App\Application\Finance\CostCenter\Actions;

use App\Domain\Finance\CostCenter\Repositories\CostCenterRepositoryInterface;
use App\Domain\Finance\CostCenter\Services\CostCenterDomainService;

class DeleteCostCenterAction
{
    public function __construct(
        private readonly CostCenterRepositoryInterface $repository,
        private readonly CostCenterDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
