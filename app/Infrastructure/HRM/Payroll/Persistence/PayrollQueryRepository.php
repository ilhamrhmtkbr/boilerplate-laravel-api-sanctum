<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Payroll\Persistence;

use App\Application\HRM\Payroll\Contracts\PayrollQueryRepositoryInterface;
use App\Infrastructure\HRM\Payroll\Models\PayrollModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Payroll. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class PayrollQueryRepository extends EloquentQueryRepository implements PayrollQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return PayrollModel::query();
    }

    /** @param PayrollModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return PayrollMapper::toEntity($record);
    }
}
