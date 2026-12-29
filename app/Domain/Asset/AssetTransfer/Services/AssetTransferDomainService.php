<?php

declare(strict_types=1);

namespace App\Domain\Asset\AssetTransfer\Services;

use App\Domain\Asset\AssetTransfer\Entities\AssetTransfer;
use App\Domain\Asset\AssetTransfer\Repositories\AssetTransferRepositoryInterface;

/**
 * Aturan bisnis Asset Transfer yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class AssetTransferDomainService
{
    public function __construct(
        protected readonly AssetTransferRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(AssetTransfer $entity): void {}

    public function ensureCanUpdate(AssetTransfer $entity): void {}

    public function ensureCanDelete(AssetTransfer $entity): void {}
}
