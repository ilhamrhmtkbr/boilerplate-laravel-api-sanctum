<?php

declare(strict_types=1);

namespace App\Application\Finance\Payment\Actions;

use App\Application\Finance\Payment\DTOs\PaymentData;
use App\Domain\Finance\Payment\Entities\Payment;
use App\Domain\Finance\Payment\Repositories\PaymentRepositoryInterface;
use App\Domain\Finance\Payment\Services\PaymentDomainService;

class UpdatePaymentAction
{
    public function __construct(
        private readonly PaymentRepositoryInterface $repository,
        private readonly PaymentDomainService $service,
    ) {}

    public function handle(int $id, PaymentData $data): Payment
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
