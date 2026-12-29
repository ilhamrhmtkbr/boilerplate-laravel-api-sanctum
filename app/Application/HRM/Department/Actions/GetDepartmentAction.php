<?php

declare(strict_types=1);

namespace App\Application\HRM\Department\Actions;

use App\Domain\HRM\Department\Entities\Department;
use App\Domain\HRM\Department\Repositories\DepartmentRepositoryInterface;

class GetDepartmentAction
{
    public function __construct(
        private readonly DepartmentRepositoryInterface $repository,
    ) {}

    public function handle(int $id): Department
    {
        return $this->repository->findOrFail($id);
    }
}
