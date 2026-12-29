<?php

declare(strict_types=1);

namespace App\Infrastructure\Finance\Payment\Persistence;

use App\Application\Finance\Payment\Contracts\PaymentQueryRepositoryInterface;
use App\Infrastructure\Finance\Payment\Models\PaymentModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Payment. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class PaymentQueryRepository extends EloquentQueryRepository implements PaymentQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return PaymentModel::query();
    }

    /** @param PaymentModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return PaymentMapper::toEntity($record);
    }
}
