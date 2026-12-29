<?php

declare(strict_types=1);

namespace App\Domain\Finance\Payment\Services;

use App\Domain\Finance\Payment\Entities\Payment;
use App\Domain\Finance\Payment\Repositories\PaymentRepositoryInterface;

/**
 * Aturan bisnis Payment yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class PaymentDomainService
{
    public function __construct(
        protected readonly PaymentRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(Payment $entity): void {}

    public function ensureCanUpdate(Payment $entity): void {}

    public function ensureCanDelete(Payment $entity): void {}
}
