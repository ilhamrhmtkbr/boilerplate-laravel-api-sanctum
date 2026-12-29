<?php

declare(strict_types=1);

namespace App\Application\Sales\DeliveryOrder\Actions;

use App\Domain\Sales\DeliveryOrder\Repositories\DeliveryOrderRepositoryInterface;
use App\Domain\Sales\DeliveryOrder\Services\DeliveryOrderDomainService;

class DeleteDeliveryOrderAction
{
    public function __construct(
        private readonly DeliveryOrderRepositoryInterface $repository,
        private readonly DeliveryOrderDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
