<?php

declare(strict_types=1);

namespace App\Domain\Asset\AssetMaintenance\Services;

use App\Domain\Asset\AssetMaintenance\Entities\AssetMaintenance;
use App\Domain\Asset\AssetMaintenance\Repositories\AssetMaintenanceRepositoryInterface;

/**
 * Aturan bisnis Asset Maintenance yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class AssetMaintenanceDomainService
{
    public function __construct(
        protected readonly AssetMaintenanceRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(AssetMaintenance $entity): void {}

    public function ensureCanUpdate(AssetMaintenance $entity): void {}

    public function ensureCanDelete(AssetMaintenance $entity): void {}
}
