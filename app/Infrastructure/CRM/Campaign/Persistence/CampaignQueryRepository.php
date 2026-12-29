<?php

declare(strict_types=1);

namespace App\Infrastructure\CRM\Campaign\Persistence;

use App\Application\CRM\Campaign\Contracts\CampaignQueryRepositoryInterface;
use App\Infrastructure\CRM\Campaign\Models\CampaignModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Campaign. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class CampaignQueryRepository extends EloquentQueryRepository implements CampaignQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return CampaignModel::query();
    }

    /** @param CampaignModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return CampaignMapper::toEntity($record);
    }
}
