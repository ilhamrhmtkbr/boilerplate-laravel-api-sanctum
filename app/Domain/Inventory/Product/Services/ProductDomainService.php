<?php

declare(strict_types=1);

namespace App\Domain\Inventory\Product\Services;

use App\Domain\Inventory\Product\Entities\Product;
use App\Domain\Inventory\Product\Repositories\ProductRepositoryInterface;

/**
 * Aturan bisnis Product yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class ProductDomainService
{
    public function __construct(
        protected readonly ProductRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(Product $entity): void {}

    public function ensureCanUpdate(Product $entity): void {}

    public function ensureCanDelete(Product $entity): void {}
}
