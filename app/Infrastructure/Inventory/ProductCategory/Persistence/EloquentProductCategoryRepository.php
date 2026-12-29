<?php

declare(strict_types=1);

namespace App\Infrastructure\Inventory\ProductCategory\Persistence;

use App\Domain\Inventory\ProductCategory\Entities\ProductCategory;
use App\Domain\Inventory\ProductCategory\Exceptions\ProductCategoryNotFoundException;
use App\Domain\Inventory\ProductCategory\Repositories\ProductCategoryRepositoryInterface;
use App\Infrastructure\Inventory\ProductCategory\Models\ProductCategoryModel;

class EloquentProductCategoryRepository implements ProductCategoryRepositoryInterface
{
    public function findById(int $id): ?ProductCategory
    {
        $record = ProductCategoryModel::query()->find($id);

        return $record === null ? null : ProductCategoryMapper::toEntity($record);
    }

    public function findOrFail(int $id): ProductCategory
    {
        return $this->findById($id) ?? throw ProductCategoryNotFoundException::withId($id);
    }

    public function save(ProductCategory $entity): ProductCategory
    {
        $record = $entity->id() === null
            ? new ProductCategoryModel
            : ProductCategoryModel::query()->find($entity->id())
                ?? throw ProductCategoryNotFoundException::withId($entity->id());

        $record->fill(ProductCategoryMapper::toAttributes($entity))->save();

        return ProductCategoryMapper::toEntity($record->refresh());
    }

    public function delete(ProductCategory $entity): void
    {
        if ($entity->id() !== null) {
            ProductCategoryModel::query()->find($entity->id())?->delete();
        }
    }
}
