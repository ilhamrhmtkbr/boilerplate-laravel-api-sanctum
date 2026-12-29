<?php

declare(strict_types=1);

namespace App\Domain\Asset\Asset\Services;

use App\Domain\Asset\Asset\Entities\Asset;
use App\Domain\Asset\Asset\Repositories\AssetRepositoryInterface;

/**
 * Aturan bisnis Asset yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class AssetDomainService
{
    public function __construct(
        protected readonly AssetRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(Asset $entity): void {}

    public function ensureCanUpdate(Asset $entity): void {}

    public function ensureCanDelete(Asset $entity): void {}
}
