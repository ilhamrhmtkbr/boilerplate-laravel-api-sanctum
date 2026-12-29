<?php

declare(strict_types=1);

namespace App\Application\HRM\Attendance\Actions;

use App\Domain\HRM\Attendance\Repositories\AttendanceRepositoryInterface;
use App\Domain\HRM\Attendance\Services\AttendanceDomainService;

class DeleteAttendanceAction
{
    public function __construct(
        private readonly AttendanceRepositoryInterface $repository,
        private readonly AttendanceDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
