<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Payslip\Persistence;

use App\Application\HRM\Payslip\Contracts\PayslipQueryRepositoryInterface;
use App\Infrastructure\HRM\Payslip\Models\PayslipModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Payslip. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class PayslipQueryRepository extends EloquentQueryRepository implements PayslipQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return PayslipModel::query();
    }

    /** @param PayslipModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return PayslipMapper::toEntity($record);
    }
}
