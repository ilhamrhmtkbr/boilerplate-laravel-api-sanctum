<?php

declare(strict_types=1);

namespace App\Application\HRM\Employee\Actions;

use App\Domain\HRM\Employee\Repositories\EmployeeRepositoryInterface;
use App\Domain\HRM\Employee\Services\EmployeeDomainService;

class DeleteEmployeeAction
{
    public function __construct(
        private readonly EmployeeRepositoryInterface $repository,
        private readonly EmployeeDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
