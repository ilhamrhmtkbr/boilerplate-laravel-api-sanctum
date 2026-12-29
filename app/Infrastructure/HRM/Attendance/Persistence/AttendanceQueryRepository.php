<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Attendance\Persistence;

use App\Application\HRM\Attendance\Contracts\AttendanceQueryRepositoryInterface;
use App\Infrastructure\HRM\Attendance\Models\AttendanceModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Attendance. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class AttendanceQueryRepository extends EloquentQueryRepository implements AttendanceQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return AttendanceModel::query();
    }

    /** @param AttendanceModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return AttendanceMapper::toEntity($record);
    }
}
