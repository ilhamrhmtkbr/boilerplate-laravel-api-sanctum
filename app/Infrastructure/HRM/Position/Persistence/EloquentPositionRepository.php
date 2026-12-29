<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Position\Persistence;

use App\Domain\HRM\Position\Entities\Position;
use App\Domain\HRM\Position\Exceptions\PositionNotFoundException;
use App\Domain\HRM\Position\Repositories\PositionRepositoryInterface;
use App\Infrastructure\HRM\Position\Models\PositionModel;

class EloquentPositionRepository implements PositionRepositoryInterface
{
    public function findById(int $id): ?Position
    {
        $record = PositionModel::query()->find($id);

        return $record === null ? null : PositionMapper::toEntity($record);
    }

    public function findOrFail(int $id): Position
    {
        return $this->findById($id) ?? throw PositionNotFoundException::withId($id);
    }

    public function save(Position $entity): Position
    {
        $record = $entity->id() === null
            ? new PositionModel
            : PositionModel::query()->find($entity->id())
                ?? throw PositionNotFoundException::withId($entity->id());

        $record->fill(PositionMapper::toAttributes($entity))->save();

        return PositionMapper::toEntity($record->refresh());
    }

    public function delete(Position $entity): void
    {
        if ($entity->id() !== null) {
            PositionModel::query()->find($entity->id())?->delete();
        }
    }
}
