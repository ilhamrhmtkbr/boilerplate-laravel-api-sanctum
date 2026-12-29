<?php

declare(strict_types=1);

namespace App\Infrastructure\Accounting\GeneralLedger\Persistence;

use App\Application\Accounting\GeneralLedger\Contracts\GeneralLedgerQueryRepositoryInterface;
use App\Infrastructure\Accounting\GeneralLedger\Models\GeneralLedgerModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca General Ledger. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class GeneralLedgerQueryRepository extends EloquentQueryRepository implements GeneralLedgerQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return GeneralLedgerModel::query();
    }

    /** @param GeneralLedgerModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return GeneralLedgerMapper::toEntity($record);
    }
}
