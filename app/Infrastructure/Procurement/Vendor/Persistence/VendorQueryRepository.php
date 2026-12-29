<?php

declare(strict_types=1);

namespace App\Infrastructure\Procurement\Vendor\Persistence;

use App\Application\Procurement\Vendor\Contracts\VendorQueryRepositoryInterface;
use App\Infrastructure\Procurement\Vendor\Models\VendorModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Vendor. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class VendorQueryRepository extends EloquentQueryRepository implements VendorQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return VendorModel::query();
    }

    /** @param VendorModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return VendorMapper::toEntity($record);
    }
}
