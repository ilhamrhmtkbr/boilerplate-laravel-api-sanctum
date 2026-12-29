<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\PerformanceReview\Persistence;

use App\Application\HRM\PerformanceReview\Contracts\PerformanceReviewQueryRepositoryInterface;
use App\Infrastructure\HRM\PerformanceReview\Models\PerformanceReviewModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Performance Review. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class PerformanceReviewQueryRepository extends EloquentQueryRepository implements PerformanceReviewQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return PerformanceReviewModel::query();
    }

    /** @param PerformanceReviewModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return PerformanceReviewMapper::toEntity($record);
    }
}
