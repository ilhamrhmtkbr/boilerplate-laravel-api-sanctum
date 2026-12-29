<?php

declare(strict_types=1);

namespace App\Domain\Finance\TaxRate\Services;

use App\Domain\Finance\TaxRate\Entities\TaxRate;
use App\Domain\Finance\TaxRate\Repositories\TaxRateRepositoryInterface;

/**
 * Aturan bisnis Tax Rate yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class TaxRateDomainService
{
    public function __construct(
        protected readonly TaxRateRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(TaxRate $entity): void {}

    public function ensureCanUpdate(TaxRate $entity): void {}

    public function ensureCanDelete(TaxRate $entity): void {}
}
