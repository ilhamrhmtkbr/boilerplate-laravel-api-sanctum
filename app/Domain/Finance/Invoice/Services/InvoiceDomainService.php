<?php

declare(strict_types=1);

namespace App\Domain\Finance\Invoice\Services;

use App\Domain\Finance\Invoice\Entities\Invoice;
use App\Domain\Finance\Invoice\Repositories\InvoiceRepositoryInterface;

/**
 * Aturan bisnis Invoice yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class InvoiceDomainService
{
    public function __construct(
        protected readonly InvoiceRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(Invoice $entity): void {}

    public function ensureCanUpdate(Invoice $entity): void {}

    public function ensureCanDelete(Invoice $entity): void {}
}
