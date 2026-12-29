<?php

declare(strict_types=1);

namespace App\Domain\Inventory\ProductCategory\Repositories;

use App\Domain\Inventory\ProductCategory\Entities\ProductCategory;
use App\Domain\Inventory\ProductCategory\Exceptions\ProductCategoryNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface ProductCategoryRepositoryInterface
{
    public function findById(int $id): ?ProductCategory;

    /** @throws ProductCategoryNotFoundException */
    public function findOrFail(int $id): ProductCategory;

    public function save(ProductCategory $entity): ProductCategory;

    public function delete(ProductCategory $entity): void;
}
