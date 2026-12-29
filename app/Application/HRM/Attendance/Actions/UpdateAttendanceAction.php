<?php

declare(strict_types=1);

namespace App\Application\HRM\Attendance\Actions;

use App\Application\HRM\Attendance\DTOs\AttendanceData;
use App\Domain\HRM\Attendance\Entities\Attendance;
use App\Domain\HRM\Attendance\Repositories\AttendanceRepositoryInterface;
use App\Domain\HRM\Attendance\Services\AttendanceDomainService;

class UpdateAttendanceAction
{
    public function __construct(
        private readonly AttendanceRepositoryInterface $repository,
        private readonly AttendanceDomainService $service,
    ) {}

    public function handle(int $id, AttendanceData $data): Attendance
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
