<?php

declare(strict_types=1);

namespace App\Infrastructure\Sales\SalesReturn\Persistence;

use App\Application\Sales\SalesReturn\Contracts\SalesReturnQueryRepositoryInterface;
use App\Infrastructure\Sales\SalesReturn\Models\SalesReturnModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Sales Return. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class SalesReturnQueryRepository extends EloquentQueryRepository implements SalesReturnQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return SalesReturnModel::query();
    }

    /** @param SalesReturnModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return SalesReturnMapper::toEntity($record);
    }
}
