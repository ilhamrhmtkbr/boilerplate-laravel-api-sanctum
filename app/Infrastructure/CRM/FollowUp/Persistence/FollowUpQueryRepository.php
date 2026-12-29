<?php

declare(strict_types=1);

namespace App\Infrastructure\CRM\FollowUp\Persistence;

use App\Application\CRM\FollowUp\Contracts\FollowUpQueryRepositoryInterface;
use App\Infrastructure\CRM\FollowUp\Models\FollowUpModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Follow Up. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class FollowUpQueryRepository extends EloquentQueryRepository implements FollowUpQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return FollowUpModel::query();
    }

    /** @param FollowUpModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return FollowUpMapper::toEntity($record);
    }
}
