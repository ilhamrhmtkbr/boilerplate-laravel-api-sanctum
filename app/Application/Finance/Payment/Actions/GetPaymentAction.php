<?php

declare(strict_types=1);

namespace App\Application\Finance\Payment\Actions;

use App\Domain\Finance\Payment\Entities\Payment;
use App\Domain\Finance\Payment\Repositories\PaymentRepositoryInterface;

class GetPaymentAction
{
    public function __construct(
        private readonly PaymentRepositoryInterface $repository,
    ) {}

    public function handle(int $id): Payment
    {
        return $this->repository->findOrFail($id);
    }
}
