<?php

declare(strict_types=1);

namespace App\Infrastructure\CRM\Lead\Persistence;

use App\Application\CRM\Lead\Contracts\LeadQueryRepositoryInterface;
use App\Infrastructure\CRM\Lead\Models\LeadModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Lead. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class LeadQueryRepository extends EloquentQueryRepository implements LeadQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return LeadModel::query();
    }

    /** @param LeadModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return LeadMapper::toEntity($record);
    }
}
