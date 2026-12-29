<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\Invoice\Persistence;

use App\Application\Finance\Invoice\Contracts\InvoiceQueryRepositoryInterface;
use App\Infrastructure\Finance\Invoice\Models\InvoiceModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Invoice. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class InvoiceQueryRepository extends EloquentQueryRepository implements InvoiceQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return InvoiceModel::query();
    }

    /** @param InvoiceModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return InvoiceMapper::toEntity($record);
    }
}
