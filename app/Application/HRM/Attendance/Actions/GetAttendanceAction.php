<?php

declare(strict_types=1);

namespace App\Application\HRM\Attendance\Actions;

use App\Domain\HRM\Attendance\Entities\Attendance;
use App\Domain\HRM\Attendance\Repositories\AttendanceRepositoryInterface;

class GetAttendanceAction
{
    public function __construct(
        private readonly AttendanceRepositoryInterface $repository,
    ) {}

    public function handle(int $id): Attendance
    {
        return $this->repository->findOrFail($id);
    }
}
