<?php

declare(strict_types=1);

namespace App\Infrastructure\CRM\Activity\Persistence;

use App\Application\CRM\Activity\Contracts\ActivityQueryRepositoryInterface;
use App\Infrastructure\CRM\Activity\Models\ActivityModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Activity. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class ActivityQueryRepository extends EloquentQueryRepository implements ActivityQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return ActivityModel::query();
    }

    /** @param ActivityModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return ActivityMapper::toEntity($record);
    }
}
