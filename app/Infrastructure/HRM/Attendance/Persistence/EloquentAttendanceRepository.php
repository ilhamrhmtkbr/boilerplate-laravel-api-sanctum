<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Attendance\Persistence;

use App\Domain\HRM\Attendance\Entities\Attendance;
use App\Domain\HRM\Attendance\Exceptions\AttendanceNotFoundException;
use App\Domain\HRM\Attendance\Repositories\AttendanceRepositoryInterface;
use App\Infrastructure\HRM\Attendance\Models\AttendanceModel;

class EloquentAttendanceRepository implements AttendanceRepositoryInterface
{
    public function findById(int $id): ?Attendance
    {
        $record = AttendanceModel::query()->find($id);

        return $record === null ? null : AttendanceMapper::toEntity($record);
    }

    public function findOrFail(int $id): Attendance
    {
        return $this->findById($id) ?? throw AttendanceNotFoundException::withId($id);
    }

    public function save(Attendance $entity): Attendance
    {
        $record = $entity->id() === null
            ? new AttendanceModel
            : AttendanceModel::query()->find($entity->id())
                ?? throw AttendanceNotFoundException::withId($entity->id());

        $record->fill(AttendanceMapper::toAttributes($entity))->save();

        return AttendanceMapper::toEntity($record->refresh());
    }

    public function delete(Attendance $entity): void
    {
        if ($entity->id() !== null) {
            AttendanceModel::query()->find($entity->id())?->delete();
        }
    }
}
