<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Training\Persistence;

use App\Application\HRM\Training\Contracts\TrainingQueryRepositoryInterface;
use App\Infrastructure\HRM\Training\Models\TrainingModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Training. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class TrainingQueryRepository extends EloquentQueryRepository implements TrainingQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return TrainingModel::query();
    }

    /** @param TrainingModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return TrainingMapper::toEntity($record);
    }
}
