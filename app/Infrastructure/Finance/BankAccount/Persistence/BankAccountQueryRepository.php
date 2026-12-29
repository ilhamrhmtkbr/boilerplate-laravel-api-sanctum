<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\BankAccount\Persistence;

use App\Application\Finance\BankAccount\Contracts\BankAccountQueryRepositoryInterface;
use App\Infrastructure\Finance\BankAccount\Models\BankAccountModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Bank Account. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class BankAccountQueryRepository extends EloquentQueryRepository implements BankAccountQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return BankAccountModel::query();
    }

    /** @param BankAccountModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return BankAccountMapper::toEntity($record);
    }
}
