<?php

declare(strict_types=1);

namespace App\Application\HRM\Payroll\Actions;

use App\Domain\HRM\Payroll\Entities\Payroll;
use App\Domain\HRM\Payroll\Repositories\PayrollRepositoryInterface;

class GetPayrollAction
{
    public function __construct(
        private readonly PayrollRepositoryInterface $repository,
    ) {}

    public function handle(int $id): Payroll
    {
        return $this->repository->findOrFail($id);
    }
}
