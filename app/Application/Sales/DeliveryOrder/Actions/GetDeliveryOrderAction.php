<?php

declare(strict_types=1);

namespace App\Application\Sales\DeliveryOrder\Actions;

use App\Domain\Sales\DeliveryOrder\Entities\DeliveryOrder;
use App\Domain\Sales\DeliveryOrder\Repositories\DeliveryOrderRepositoryInterface;

class GetDeliveryOrderAction
{
    public function __construct(
        private readonly DeliveryOrderRepositoryInterface $repository,
    ) {}

    public function handle(int $id): DeliveryOrder
    {
        return $this->repository->findOrFail($id);
    }
}
