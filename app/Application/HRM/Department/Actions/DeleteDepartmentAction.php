<?php

declare(strict_types=1);

namespace App\Application\HRM\Department\Actions;

use App\Domain\HRM\Department\Repositories\DepartmentRepositoryInterface;
use App\Domain\HRM\Department\Services\DepartmentDomainService;

class DeleteDepartmentAction
{
    public function __construct(
        private readonly DepartmentRepositoryInterface $repository,
        private readonly DepartmentDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
