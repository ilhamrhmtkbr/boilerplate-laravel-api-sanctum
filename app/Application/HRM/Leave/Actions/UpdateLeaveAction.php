<?php

declare(strict_types=1);

namespace App\Application\HRM\Leave\Actions;

use App\Application\HRM\Leave\DTOs\LeaveData;
use App\Domain\HRM\Leave\Entities\Leave;
use App\Domain\HRM\Leave\Repositories\LeaveRepositoryInterface;
use App\Domain\HRM\Leave\Services\LeaveDomainService;

class UpdateLeaveAction
{
    public function __construct(
        private readonly LeaveRepositoryInterface $repository,
        private readonly LeaveDomainService $service,
    ) {}

    public function handle(int $id, LeaveData $data): Leave
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
