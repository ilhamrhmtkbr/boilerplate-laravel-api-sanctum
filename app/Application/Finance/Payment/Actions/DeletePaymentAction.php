<?php

declare(strict_types=1);

namespace App\Application\Finance\Payment\Actions;

use App\Domain\Finance\Payment\Repositories\PaymentRepositoryInterface;
use App\Domain\Finance\Payment\Services\PaymentDomainService;

class DeletePaymentAction
{
    public function __construct(
        private readonly PaymentRepositoryInterface $repository,
        private readonly PaymentDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
