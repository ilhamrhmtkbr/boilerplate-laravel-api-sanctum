<?php

declare(strict_types=1);

namespace App\Infrastructure\Procurement\PurchaseRequest\Persistence;

use App\Domain\Procurement\PurchaseRequest\Entities\PurchaseRequest;
use App\Domain\Procurement\PurchaseRequest\Exceptions\PurchaseRequestNotFoundException;
use App\Domain\Procurement\PurchaseRequest\Repositories\PurchaseRequestRepositoryInterface;
use App\Infrastructure\Procurement\PurchaseRequest\Models\PurchaseRequestModel;

class EloquentPurchaseRequestRepository implements PurchaseRequestRepositoryInterface
{
    public function findById(int $id): ?PurchaseRequest
    {
        $record = PurchaseRequestModel::query()->find($id);

        return $record === null ? null : PurchaseRequestMapper::toEntity($record);
    }

    public function findOrFail(int $id): PurchaseRequest
    {
        return $this->findById($id) ?? throw PurchaseRequestNotFoundException::withId($id);
    }

    public function save(PurchaseRequest $entity): PurchaseRequest
    {
        $record = $entity->id() === null
            ? new PurchaseRequestModel
            : PurchaseRequestModel::query()->find($entity->id())
                ?? throw PurchaseRequestNotFoundException::withId($entity->id());

        $record->fill(PurchaseRequestMapper::toAttributes($entity))->save();

        return PurchaseRequestMapper::toEntity($record->refresh());
    }

    public function delete(PurchaseRequest $entity): void
    {
        if ($entity->id() !== null) {
            PurchaseRequestModel::query()->find($entity->id())?->delete();
        }
    }
}
