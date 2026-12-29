<?php

declare(strict_types=1);

namespace App\Application\Sales\SalesOrder\Actions;

use App\Domain\Sales\SalesOrder\Repositories\SalesOrderRepositoryInterface;
use App\Domain\Sales\SalesOrder\Services\SalesOrderDomainService;

class DeleteSalesOrderAction
{
    public function __construct(
        private readonly SalesOrderRepositoryInterface $repository,
        private readonly SalesOrderDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
