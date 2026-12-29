<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\Budget\Persistence;

use App\Application\Finance\Budget\Contracts\BudgetQueryRepositoryInterface;
use App\Infrastructure\Finance\Budget\Models\BudgetModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Budget. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class BudgetQueryRepository extends EloquentQueryRepository implements BudgetQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return BudgetModel::query();
    }

    /** @param BudgetModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return BudgetMapper::toEntity($record);
    }
}
