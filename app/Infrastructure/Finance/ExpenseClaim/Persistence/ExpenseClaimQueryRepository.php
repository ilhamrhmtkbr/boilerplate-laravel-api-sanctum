<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\ExpenseClaim\Persistence;

use App\Application\Finance\ExpenseClaim\Contracts\ExpenseClaimQueryRepositoryInterface;
use App\Infrastructure\Finance\ExpenseClaim\Models\ExpenseClaimModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Expense Claim. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class ExpenseClaimQueryRepository extends EloquentQueryRepository implements ExpenseClaimQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return ExpenseClaimModel::query();
    }

    /** @param ExpenseClaimModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return ExpenseClaimMapper::toEntity($record);
    }
}
