<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\Account\Persistence;

use App\Application\Finance\Account\Contracts\AccountQueryRepositoryInterface;
use App\Infrastructure\Finance\Account\Models\AccountModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Account. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class AccountQueryRepository extends EloquentQueryRepository implements AccountQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return AccountModel::query();
    }

    /** @param AccountModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return AccountMapper::toEntity($record);
    }
}
