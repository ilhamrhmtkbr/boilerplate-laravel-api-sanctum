<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\PerformanceReview\Persistence;

use App\Domain\HRM\PerformanceReview\Entities\PerformanceReview;
use App\Domain\HRM\PerformanceReview\Exceptions\PerformanceReviewNotFoundException;
use App\Domain\HRM\PerformanceReview\Repositories\PerformanceReviewRepositoryInterface;
use App\Infrastructure\HRM\PerformanceReview\Models\PerformanceReviewModel;

class EloquentPerformanceReviewRepository implements PerformanceReviewRepositoryInterface
{
    public function findById(int $id): ?PerformanceReview
    {
        $record = PerformanceReviewModel::query()->find($id);

        return $record === null ? null : PerformanceReviewMapper::toEntity($record);
    }

    public function findOrFail(int $id): PerformanceReview
    {
        return $this->findById($id) ?? throw PerformanceReviewNotFoundException::withId($id);
    }

    public function save(PerformanceReview $entity): PerformanceReview
    {
        $record = $entity->id() === null
            ? new PerformanceReviewModel
            : PerformanceReviewModel::query()->find($entity->id())
                ?? throw PerformanceReviewNotFoundException::withId($entity->id());

        $record->fill(PerformanceReviewMapper::toAttributes($entity))->save();

        return PerformanceReviewMapper::toEntity($record->refresh());
    }

    public function delete(PerformanceReview $entity): void
    {
        if ($entity->id() !== null) {
            PerformanceReviewModel::query()->find($entity->id())?->delete();
        }
    }
}
