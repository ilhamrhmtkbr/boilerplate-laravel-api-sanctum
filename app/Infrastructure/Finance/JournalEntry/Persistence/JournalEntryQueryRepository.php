<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\JournalEntry\Persistence;

use App\Application\Finance\JournalEntry\Contracts\JournalEntryQueryRepositoryInterface;
use App\Infrastructure\Finance\JournalEntry\Models\JournalEntryModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Journal Entry. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class JournalEntryQueryRepository extends EloquentQueryRepository implements JournalEntryQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return JournalEntryModel::query();
    }

    /** @param JournalEntryModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return JournalEntryMapper::toEntity($record);
    }
}
