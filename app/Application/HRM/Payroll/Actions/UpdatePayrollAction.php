<?php

declare(strict_types=1);

namespace App\Application\HRM\Payroll\Actions;

use App\Application\HRM\Payroll\DTOs\PayrollData;
use App\Domain\HRM\Payroll\Entities\Payroll;
use App\Domain\HRM\Payroll\Repositories\PayrollRepositoryInterface;
use App\Domain\HRM\Payroll\Services\PayrollDomainService;

class UpdatePayrollAction
{
    public function __construct(
        private readonly PayrollRepositoryInterface $repository,
        private readonly PayrollDomainService $service,
    ) {}

    public function handle(int $id, PayrollData $data): Payroll
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
