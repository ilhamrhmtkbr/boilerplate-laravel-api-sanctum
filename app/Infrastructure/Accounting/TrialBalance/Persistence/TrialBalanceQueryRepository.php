<?php

declare(strict_types=1);

namespace App\Infrastructure\Accounting\TrialBalance\Persistence;

use App\Application\Accounting\TrialBalance\Contracts\TrialBalanceQueryRepositoryInterface;
use App\Infrastructure\Accounting\TrialBalance\Models\TrialBalanceModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Trial Balance. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class TrialBalanceQueryRepository extends EloquentQueryRepository implements TrialBalanceQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return TrialBalanceModel::query();
    }

    /** @param TrialBalanceModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return TrialBalanceMapper::toEntity($record);
    }
}
