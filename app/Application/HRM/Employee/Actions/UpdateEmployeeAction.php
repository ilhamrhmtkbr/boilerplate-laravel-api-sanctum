<?php

declare(strict_types=1);

namespace App\Application\HRM\Employee\Actions;

use App\Application\HRM\Employee\DTOs\EmployeeData;
use App\Domain\HRM\Employee\Entities\Employee;
use App\Domain\HRM\Employee\Repositories\EmployeeRepositoryInterface;
use App\Domain\HRM\Employee\Services\EmployeeDomainService;

class UpdateEmployeeAction
{
    public function __construct(
        private readonly EmployeeRepositoryInterface $repository,
        private readonly EmployeeDomainService $service,
    ) {}

    public function handle(int $id, EmployeeData $data): Employee
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
