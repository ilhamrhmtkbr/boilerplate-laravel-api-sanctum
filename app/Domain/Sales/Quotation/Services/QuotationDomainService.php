<?php

declare(strict_types=1);

namespace App\Domain\Sales\Quotation\Services;

use App\Domain\Sales\Quotation\Entities\Quotation;
use App\Domain\Sales\Quotation\Repositories\QuotationRepositoryInterface;

/**
 * Aturan bisnis Quotation yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class QuotationDomainService
{
    public function __construct(
        protected readonly QuotationRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(Quotation $entity): void {}

    public function ensureCanUpdate(Quotation $entity): void {}

    public function ensureCanDelete(Quotation $entity): void {}
}
