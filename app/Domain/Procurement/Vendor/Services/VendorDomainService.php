<?php

declare(strict_types=1);

namespace App\Domain\Procurement\Vendor\Services;

use App\Domain\Procurement\Vendor\Entities\Vendor;
use App\Domain\Procurement\Vendor\Repositories\VendorRepositoryInterface;

/**
 * Aturan bisnis Vendor yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class VendorDomainService
{
    public function __construct(
        protected readonly VendorRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(Vendor $entity): void {}

    public function ensureCanUpdate(Vendor $entity): void {}

    public function ensureCanDelete(Vendor $entity): void {}
}
