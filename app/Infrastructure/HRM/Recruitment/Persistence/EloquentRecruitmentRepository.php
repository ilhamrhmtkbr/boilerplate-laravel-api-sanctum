<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Recruitment\Persistence;

use App\Domain\HRM\Recruitment\Entities\Recruitment;
use App\Domain\HRM\Recruitment\Exceptions\RecruitmentNotFoundException;
use App\Domain\HRM\Recruitment\Repositories\RecruitmentRepositoryInterface;
use App\Infrastructure\HRM\Recruitment\Models\RecruitmentModel;

class EloquentRecruitmentRepository implements RecruitmentRepositoryInterface
{
    public function findById(int $id): ?Recruitment
    {
        $record = RecruitmentModel::query()->find($id);

        return $record === null ? null : RecruitmentMapper::toEntity($record);
    }

    public function findOrFail(int $id): Recruitment
    {
        return $this->findById($id) ?? throw RecruitmentNotFoundException::withId($id);
    }

    public function save(Recruitment $entity): Recruitment
    {
        $record = $entity->id() === null
            ? new RecruitmentModel
            : RecruitmentModel::query()->find($entity->id())
                ?? throw RecruitmentNotFoundException::withId($entity->id());

        $record->fill(RecruitmentMapper::toAttributes($entity))->save();

        return RecruitmentMapper::toEntity($record->refresh());
    }

    public function delete(Recruitment $entity): void
    {
        if ($entity->id() !== null) {
            RecruitmentModel::query()->find($entity->id())?->delete();
        }
    }
}
