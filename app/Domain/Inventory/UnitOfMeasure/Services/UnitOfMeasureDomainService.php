<?php

declare(strict_types=1);

namespace App\Domain\Inventory\UnitOfMeasure\Services;

use App\Domain\Inventory\UnitOfMeasure\Entities\UnitOfMeasure;
use App\Domain\Inventory\UnitOfMeasure\Repositories\UnitOfMeasureRepositoryInterface;

/**
 * Aturan bisnis Unit Of Measure yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class UnitOfMeasureDomainService
{
    public function __construct(
        protected readonly UnitOfMeasureRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(UnitOfMeasure $entity): void {}

    public function ensureCanUpdate(UnitOfMeasure $entity): void {}

    public function ensureCanDelete(UnitOfMeasure $entity): void {}
}
