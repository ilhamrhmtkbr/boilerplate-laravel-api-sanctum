<?php

declare(strict_types=1);

namespace App\Infrastructure\Procurement\GoodsReceipt\Persistence;

use App\Domain\Procurement\GoodsReceipt\Entities\GoodsReceipt;
use App\Domain\Procurement\GoodsReceipt\Exceptions\GoodsReceiptNotFoundException;
use App\Domain\Procurement\GoodsReceipt\Repositories\GoodsReceiptRepositoryInterface;
use App\Infrastructure\Procurement\GoodsReceipt\Models\GoodsReceiptModel;

class EloquentGoodsReceiptRepository implements GoodsReceiptRepositoryInterface
{
    public function findById(int $id): ?GoodsReceipt
    {
        $record = GoodsReceiptModel::query()->find($id);

        return $record === null ? null : GoodsReceiptMapper::toEntity($record);
    }

    public function findOrFail(int $id): GoodsReceipt
    {
        return $this->findById($id) ?? throw GoodsReceiptNotFoundException::withId($id);
    }

    public function save(GoodsReceipt $entity): GoodsReceipt
    {
        $record = $entity->id() === null
            ? new GoodsReceiptModel
            : GoodsReceiptModel::query()->find($entity->id())
                ?? throw GoodsReceiptNotFoundException::withId($entity->id());

        $record->fill(GoodsReceiptMapper::toAttributes($entity))->save();

        return GoodsReceiptMapper::toEntity($record->refresh());
    }

    public function delete(GoodsReceipt $entity): void
    {
        if ($entity->id() !== null) {
            GoodsReceiptModel::query()->find($entity->id())?->delete();
        }
    }
}
