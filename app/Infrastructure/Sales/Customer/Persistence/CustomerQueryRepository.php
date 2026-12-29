<?php

declare(strict_types=1);

namespace App\Infrastructure\Sales\Customer\Persistence;

use App\Application\Sales\Customer\Contracts\CustomerQueryRepositoryInterface;
use App\Infrastructure\Sales\Customer\Models\CustomerModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Customer. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class CustomerQueryRepository extends EloquentQueryRepository implements CustomerQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return CustomerModel::query();
    }

    /** @param CustomerModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return CustomerMapper::toEntity($record);
    }
}
