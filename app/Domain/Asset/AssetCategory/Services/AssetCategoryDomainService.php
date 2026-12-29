<?php

declare(strict_types=1);

namespace App\Domain\Asset\AssetCategory\Services;

use App\Domain\Asset\AssetCategory\Entities\AssetCategory;
use App\Domain\Asset\AssetCategory\Repositories\AssetCategoryRepositoryInterface;

/**
 * Aturan bisnis Asset Category yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class AssetCategoryDomainService
{
    public function __construct(
        protected readonly AssetCategoryRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(AssetCategory $entity): void {}

    public function ensureCanUpdate(AssetCategory $entity): void {}

    public function ensureCanDelete(AssetCategory $entity): void {}
}
