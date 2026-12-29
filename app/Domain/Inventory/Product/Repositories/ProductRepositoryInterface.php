<?php

declare(strict_types=1);

namespace App\Domain\Inventory\Product\Repositories;

use App\Domain\Inventory\Product\Entities\Product;
use App\Domain\Inventory\Product\Exceptions\ProductNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface ProductRepositoryInterface
{
    public function findById(int $id): ?Product;

    /** @throws ProductNotFoundException */
    public function findOrFail(int $id): Product;

    public function save(Product $entity): Product;

    public function delete(Product $entity): void;
}
