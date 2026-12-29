<?php

declare(strict_types=1);

namespace App\Infrastructure\Accounting\ClosingEntry\Persistence;

use App\Application\Accounting\ClosingEntry\Contracts\ClosingEntryQueryRepositoryInterface;
use App\Infrastructure\Accounting\ClosingEntry\Models\ClosingEntryModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Closing Entry. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class ClosingEntryQueryRepository extends EloquentQueryRepository implements ClosingEntryQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return ClosingEntryModel::query();
    }

    /** @param ClosingEntryModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return ClosingEntryMapper::toEntity($record);
    }
}
