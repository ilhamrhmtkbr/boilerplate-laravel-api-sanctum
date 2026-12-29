<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Recruitment\Persistence;

use App\Application\HRM\Recruitment\Contracts\RecruitmentQueryRepositoryInterface;
use App\Infrastructure\HRM\Recruitment\Models\RecruitmentModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Recruitment. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class RecruitmentQueryRepository extends EloquentQueryRepository implements RecruitmentQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return RecruitmentModel::query();
    }

    /** @param RecruitmentModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return RecruitmentMapper::toEntity($record);
    }
}
