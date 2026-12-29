<?php

declare(strict_types=1);

namespace App\Infrastructure\CRM\Contact\Persistence;

use App\Application\CRM\Contact\Contracts\ContactQueryRepositoryInterface;
use App\Infrastructure\CRM\Contact\Models\ContactModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Contact. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class ContactQueryRepository extends EloquentQueryRepository implements ContactQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return ContactModel::query();
    }

    /** @param ContactModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return ContactMapper::toEntity($record);
    }
}
