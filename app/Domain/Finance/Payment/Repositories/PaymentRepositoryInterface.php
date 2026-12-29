<?php

declare(strict_types=1);

namespace App\Domain\Finance\Payment\Repositories;

use App\Domain\Finance\Payment\Entities\Payment;
use App\Domain\Finance\Payment\Exceptions\PaymentNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface PaymentRepositoryInterface
{
    public function findById(int $id): ?Payment;

    /** @throws PaymentNotFoundException */
    public function findOrFail(int $id): Payment;

    public function save(Payment $entity): Payment;

    public function delete(Payment $entity): void;
}
