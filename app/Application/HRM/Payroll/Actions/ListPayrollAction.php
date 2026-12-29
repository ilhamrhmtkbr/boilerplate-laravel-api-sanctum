<?php

declare(strict_types=1);

namespace App\Application\HRM\Payroll\Actions;

use App\Application\HRM\Payroll\Contracts\PayrollQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListPayrollAction
{
    public function __construct(
        private readonly PayrollQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\HRM\Payroll\Entities\Payroll> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
