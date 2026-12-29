<?php

declare(strict_types=1);

namespace App\Infrastructure\Inventory\Product\Persistence;

use App\Domain\Inventory\Product\Entities\Product;
use App\Domain\Inventory\Product\Exceptions\ProductNotFoundException;
use App\Domain\Inventory\Product\Repositories\ProductRepositoryInterface;
use App\Infrastructure\Inventory\Product\Models\ProductModel;

class EloquentProductRepository implements ProductRepositoryInterface
{
    public function findById(int $id): ?Product
    {
        $record = ProductModel::query()->find($id);

        return $record === null ? null : ProductMapper::toEntity($record);
    }

    public function findOrFail(int $id): Product
    {
        return $this->findById($id) ?? throw ProductNotFoundException::withId($id);
    }

    public function save(Product $entity): Product
    {
        $record = $entity->id() === null
            ? new ProductModel
            : ProductModel::query()->find($entity->id())
                ?? throw ProductNotFoundException::withId($entity->id());

        $record->fill(ProductMapper::toAttributes($entity))->save();

        return ProductMapper::toEntity($record->refresh());
    }

    public function delete(Product $entity): void
    {
        if ($entity->id() !== null) {
            ProductModel::query()->find($entity->id())?->delete();
        }
    }
}
