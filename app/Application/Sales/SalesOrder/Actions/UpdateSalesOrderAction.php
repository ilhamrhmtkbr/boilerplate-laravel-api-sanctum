<?php

declare(strict_types=1);

namespace App\Application\Sales\SalesOrder\Actions;

use App\Application\Sales\SalesOrder\DTOs\SalesOrderData;
use App\Domain\Sales\SalesOrder\Entities\SalesOrder;
use App\Domain\Sales\SalesOrder\Repositories\SalesOrderRepositoryInterface;
use App\Domain\Sales\SalesOrder\Services\SalesOrderDomainService;

class UpdateSalesOrderAction
{
    public function __construct(
        private readonly SalesOrderRepositoryInterface $repository,
        private readonly SalesOrderDomainService $service,
    ) {}

    public function handle(int $id, SalesOrderData $data): SalesOrder
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
