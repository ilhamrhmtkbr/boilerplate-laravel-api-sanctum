<?php

declare(strict_types=1);

namespace App\Application\Sales\DeliveryOrder\Actions;

use App\Application\Sales\DeliveryOrder\DTOs\DeliveryOrderData;
use App\Domain\Sales\DeliveryOrder\Entities\DeliveryOrder;
use App\Domain\Sales\DeliveryOrder\Repositories\DeliveryOrderRepositoryInterface;
use App\Domain\Sales\DeliveryOrder\Services\DeliveryOrderDomainService;

class UpdateDeliveryOrderAction
{
    public function __construct(
        private readonly DeliveryOrderRepositoryInterface $repository,
        private readonly DeliveryOrderDomainService $service,
    ) {}

    public function handle(int $id, DeliveryOrderData $data): DeliveryOrder
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
