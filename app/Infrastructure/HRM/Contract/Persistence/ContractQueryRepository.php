<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Contract\Persistence;

use App\Application\HRM\Contract\Contracts\ContractQueryRepositoryInterface;
use App\Infrastructure\HRM\Contract\Models\ContractModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Contract. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class ContractQueryRepository extends EloquentQueryRepository implements ContractQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return ContractModel::query();
    }

    /** @param ContractModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return ContractMapper::toEntity($record);
    }
}
