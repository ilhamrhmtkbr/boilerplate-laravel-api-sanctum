<?php

declare(strict_types=1);

namespace App\Application\HRM\Department\Actions;

use App\Application\HRM\Department\Contracts\DepartmentQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListDepartmentAction
{
    public function __construct(
        private readonly DepartmentQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\HRM\Department\Entities\Department> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
