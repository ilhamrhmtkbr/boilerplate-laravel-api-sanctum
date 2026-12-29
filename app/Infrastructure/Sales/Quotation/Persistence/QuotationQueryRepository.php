<?php

declare(strict_types=1);

namespace App\Infrastructure\Sales\Quotation\Persistence;

use App\Application\Sales\Quotation\Contracts\QuotationQueryRepositoryInterface;
use App\Infrastructure\Sales\Quotation\Models\QuotationModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Quotation. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class QuotationQueryRepository extends EloquentQueryRepository implements QuotationQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return QuotationModel::query();
    }

    /** @param QuotationModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return QuotationMapper::toEntity($record);
    }
}
