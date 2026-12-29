<?php

declare(strict_types=1);

namespace App\Domain\Asset\AssetDisposal\Services;

use App\Domain\Asset\AssetDisposal\Entities\AssetDisposal;
use App\Domain\Asset\AssetDisposal\Repositories\AssetDisposalRepositoryInterface;

/**
 * Aturan bisnis Asset Disposal yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class AssetDisposalDomainService
{
    public function __construct(
        protected readonly AssetDisposalRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(AssetDisposal $entity): void {}

    public function ensureCanUpdate(AssetDisposal $entity): void {}

    public function ensureCanDelete(AssetDisposal $entity): void {}
}
