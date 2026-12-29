<?php

declare(strict_types=1);

namespace App\Domain\Procurement\PurchaseRequest\Services;

use App\Domain\Procurement\PurchaseRequest\Entities\PurchaseRequest;
use App\Domain\Procurement\PurchaseRequest\Repositories\PurchaseRequestRepositoryInterface;

/**
 * Aturan bisnis Purchase Request yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class PurchaseRequestDomainService
{
    public function __construct(
        protected readonly PurchaseRequestRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(PurchaseRequest $entity): void {}

    public function ensureCanUpdate(PurchaseRequest $entity): void {}

    public function ensureCanDelete(PurchaseRequest $entity): void {}
}
