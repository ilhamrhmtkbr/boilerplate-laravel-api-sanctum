<?php

declare(strict_types=1);

namespace App\Application\HRM\Payroll\Actions;

use App\Domain\HRM\Payroll\Repositories\PayrollRepositoryInterface;
use App\Domain\HRM\Payroll\Services\PayrollDomainService;

class DeletePayrollAction
{
    public function __construct(
        private readonly PayrollRepositoryInterface $repository,
        private readonly PayrollDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
