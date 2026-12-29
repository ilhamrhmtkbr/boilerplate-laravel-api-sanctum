<?php

declare(strict_types=1);

namespace App\Domain\Sales\Customer\Services;

use App\Domain\Sales\Customer\Entities\Customer;
use App\Domain\Sales\Customer\Repositories\CustomerRepositoryInterface;

/**
 * Aturan bisnis Customer yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class CustomerDomainService
{
    public function __construct(
        protected readonly CustomerRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(Customer $entity): void {}

    public function ensureCanUpdate(Customer $entity): void {}

    public function ensureCanDelete(Customer $entity): void {}
}
