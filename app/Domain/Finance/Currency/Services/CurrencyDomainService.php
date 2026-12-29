<?php

declare(strict_types=1);

namespace App\Domain\Finance\Currency\Services;

use App\Domain\Finance\Currency\Entities\Currency;
use App\Domain\Finance\Currency\Repositories\CurrencyRepositoryInterface;

/**
 * Aturan bisnis Currency yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class CurrencyDomainService
{
    public function __construct(
        protected readonly CurrencyRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(Currency $entity): void {}

    public function ensureCanUpdate(Currency $entity): void {}

    public function ensureCanDelete(Currency $entity): void {}
}
