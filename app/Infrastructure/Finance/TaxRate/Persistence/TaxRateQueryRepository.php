<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\TaxRate\Persistence;

use App\Application\Finance\TaxRate\Contracts\TaxRateQueryRepositoryInterface;
use App\Infrastructure\Finance\TaxRate\Models\TaxRateModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Tax Rate. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class TaxRateQueryRepository extends EloquentQueryRepository implements TaxRateQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return TaxRateModel::query();
    }

    /** @param TaxRateModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return TaxRateMapper::toEntity($record);
    }
}
