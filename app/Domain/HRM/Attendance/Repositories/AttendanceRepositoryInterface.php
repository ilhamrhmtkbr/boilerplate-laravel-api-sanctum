<?php

declare(strict_types=1);

namespace App\Domain\HRM\Attendance\Repositories;

use App\Domain\HRM\Attendance\Entities\Attendance;
use App\Domain\HRM\Attendance\Exceptions\AttendanceNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface AttendanceRepositoryInterface
{
    public function findById(int $id): ?Attendance;

    /** @throws AttendanceNotFoundException */
    public function findOrFail(int $id): Attendance;

    public function save(Attendance $entity): Attendance;

    public function delete(Attendance $entity): void;
}
