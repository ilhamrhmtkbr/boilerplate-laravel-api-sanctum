<?php

declare(strict_types=1);

namespace App\Domain\Finance\FiscalYear\Services;

use App\Domain\Finance\FiscalYear\Entities\FiscalYear;
use App\Domain\Finance\FiscalYear\Repositories\FiscalYearRepositoryInterface;

/**
 * Aturan bisnis Fiscal Year yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class FiscalYearDomainService
{
    public function __construct(
        protected readonly FiscalYearRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(FiscalYear $entity): void {}

    public function ensureCanUpdate(FiscalYear $entity): void {}

    public function ensureCanDelete(FiscalYear $entity): void {}
}
