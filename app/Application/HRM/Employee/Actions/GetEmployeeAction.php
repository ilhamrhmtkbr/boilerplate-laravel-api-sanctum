<?php

declare(strict_types=1);

namespace App\Application\HRM\Employee\Actions;

use App\Domain\HRM\Employee\Entities\Employee;
use App\Domain\HRM\Employee\Repositories\EmployeeRepositoryInterface;

class GetEmployeeAction
{
    public function __construct(
        private readonly EmployeeRepositoryInterface $repository,
    ) {}

    public function handle(int $id): Employee
    {
        return $this->repository->findOrFail($id);
    }
}
