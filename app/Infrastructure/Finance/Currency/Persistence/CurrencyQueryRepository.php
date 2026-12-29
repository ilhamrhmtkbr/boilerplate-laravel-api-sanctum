<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\Currency\Persistence;

use App\Application\Finance\Currency\Contracts\CurrencyQueryRepositoryInterface;
use App\Infrastructure\Finance\Currency\Models\CurrencyModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Currency. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class CurrencyQueryRepository extends EloquentQueryRepository implements CurrencyQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return CurrencyModel::query();
    }

    /** @param CurrencyModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return CurrencyMapper::toEntity($record);
    }
}
