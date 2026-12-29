<?php

declare(strict_types=1);

namespace App\Application\HRM\Payslip\Actions;

use App\Domain\HRM\Payslip\Entities\Payslip;
use App\Domain\HRM\Payslip\Repositories\PayslipRepositoryInterface;

class GetPayslipAction
{
    public function __construct(
        private readonly PayslipRepositoryInterface $repository,
    ) {}

    public function handle(int $id): Payslip
    {
        return $this->repository->findOrFail($id);
    }
}
