<?php

declare(strict_types=1);

namespace App\Application\HRM\Payslip\Actions;

use App\Application\HRM\Payslip\Contracts\PayslipQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListPayslipAction
{
    public function __construct(
        private readonly PayslipQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\HRM\Payslip\Entities\Payslip> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
