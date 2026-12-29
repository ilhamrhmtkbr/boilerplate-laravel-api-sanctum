<?php

declare(strict_types=1);

namespace App\Infrastructure\Procurement\VendorEvaluation\Persistence;

use App\Application\Procurement\VendorEvaluation\Contracts\VendorEvaluationQueryRepositoryInterface;
use App\Infrastructure\Procurement\VendorEvaluation\Models\VendorEvaluationModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Vendor Evaluation. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class VendorEvaluationQueryRepository extends EloquentQueryRepository implements VendorEvaluationQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return VendorEvaluationModel::query();
    }

    /** @param VendorEvaluationModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return VendorEvaluationMapper::toEntity($record);
    }
}
