<?php

declare(strict_types=1);

namespace App\Domain\Sales\PriceList\Services;

use App\Domain\Sales\PriceList\Entities\PriceList;
use App\Domain\Sales\PriceList\Repositories\PriceListRepositoryInterface;

/**
 * Aturan bisnis Price List yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class PriceListDomainService
{
    public function __construct(
        protected readonly PriceListRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(PriceList $entity): void {}

    public function ensureCanUpdate(PriceList $entity): void {}

    public function ensureCanDelete(PriceList $entity): void {}
}
