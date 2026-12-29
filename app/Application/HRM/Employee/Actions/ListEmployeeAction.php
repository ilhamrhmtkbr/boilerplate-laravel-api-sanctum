<?php

declare(strict_types=1);

namespace App\Application\HRM\Employee\Actions;

use App\Application\HRM\Employee\Contracts\EmployeeQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListEmployeeAction
{
    public function __construct(
        private readonly EmployeeQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\HRM\Employee\Entities\Employee> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
