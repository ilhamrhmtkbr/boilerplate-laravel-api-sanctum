<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\FiscalYear\Persistence;

use App\Application\Finance\FiscalYear\Contracts\FiscalYearQueryRepositoryInterface;
use App\Infrastructure\Finance\FiscalYear\Models\FiscalYearModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Fiscal Year. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class FiscalYearQueryRepository extends EloquentQueryRepository implements FiscalYearQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return FiscalYearModel::query();
    }

    /** @param FiscalYearModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return FiscalYearMapper::toEntity($record);
    }
}
