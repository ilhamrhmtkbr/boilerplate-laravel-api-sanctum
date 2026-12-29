<?php

declare(strict_types=1);

namespace App\Domain\Inventory\ProductCategory\Services;

use App\Domain\Inventory\ProductCategory\Entities\ProductCategory;
use App\Domain\Inventory\ProductCategory\Repositories\ProductCategoryRepositoryInterface;

/**
 * Aturan bisnis Product Category yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class ProductCategoryDomainService
{
    public function __construct(
        protected readonly ProductCategoryRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(ProductCategory $entity): void {}

    public function ensureCanUpdate(ProductCategory $entity): void {}

    public function ensureCanDelete(ProductCategory $entity): void {}
}
