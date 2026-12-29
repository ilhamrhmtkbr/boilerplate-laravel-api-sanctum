<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Leave\Persistence;

use App\Application\HRM\Leave\Contracts\LeaveQueryRepositoryInterface;
use App\Infrastructure\HRM\Leave\Models\LeaveModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Leave. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class LeaveQueryRepository extends EloquentQueryRepository implements LeaveQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return LeaveModel::query();
    }

    /** @param LeaveModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return LeaveMapper::toEntity($record);
    }
}
