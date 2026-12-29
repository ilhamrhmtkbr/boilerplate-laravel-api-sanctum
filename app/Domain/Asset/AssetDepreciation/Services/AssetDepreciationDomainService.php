<?php

declare(strict_types=1);

namespace App\Domain\Asset\AssetDepreciation\Services;

use App\Domain\Asset\AssetDepreciation\Entities\AssetDepreciation;
use App\Domain\Asset\AssetDepreciation\Repositories\AssetDepreciationRepositoryInterface;

/**
 * Aturan bisnis Asset Depreciation yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class AssetDepreciationDomainService
{
    public function __construct(
        protected readonly AssetDepreciationRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(AssetDepreciation $entity): void {}

    public function ensureCanUpdate(AssetDepreciation $entity): void {}

    public function ensureCanDelete(AssetDepreciation $entity): void {}
}
