<?php

declare(strict_types=1);

namespace App\Application\HRM\Department\Actions;

use App\Application\HRM\Department\DTOs\DepartmentData;
use App\Domain\HRM\Department\Entities\Department;
use App\Domain\HRM\Department\Repositories\DepartmentRepositoryInterface;
use App\Domain\HRM\Department\Services\DepartmentDomainService;

class UpdateDepartmentAction
{
    public function __construct(
        private readonly DepartmentRepositoryInterface $repository,
        private readonly DepartmentDomainService $service,
    ) {}

    public function handle(int $id, DepartmentData $data): Department
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
