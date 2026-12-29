<?php

declare(strict_types=1);

namespace App\Application\HRM\Payslip\Actions;

use App\Domain\HRM\Payslip\Repositories\PayslipRepositoryInterface;
use App\Domain\HRM\Payslip\Services\PayslipDomainService;

class DeletePayslipAction
{
    public function __construct(
        private readonly PayslipRepositoryInterface $repository,
        private readonly PayslipDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
