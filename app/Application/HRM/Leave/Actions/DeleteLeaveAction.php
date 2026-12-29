<?php

declare(strict_types=1);

namespace App\Application\HRM\Leave\Actions;

use App\Domain\HRM\Leave\Repositories\LeaveRepositoryInterface;
use App\Domain\HRM\Leave\Services\LeaveDomainService;

class DeleteLeaveAction
{
    public function __construct(
        private readonly LeaveRepositoryInterface $repository,
        private readonly LeaveDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
