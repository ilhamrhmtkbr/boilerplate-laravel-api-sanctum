<?php

declare(strict_types=1);

namespace App\Infrastructure\CRM\Opportunity\Persistence;

use App\Application\CRM\Opportunity\Contracts\OpportunityQueryRepositoryInterface;
use App\Infrastructure\CRM\Opportunity\Models\OpportunityModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Opportunity. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class OpportunityQueryRepository extends EloquentQueryRepository implements OpportunityQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return OpportunityModel::query();
    }

    /** @param OpportunityModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return OpportunityMapper::toEntity($record);
    }
}
