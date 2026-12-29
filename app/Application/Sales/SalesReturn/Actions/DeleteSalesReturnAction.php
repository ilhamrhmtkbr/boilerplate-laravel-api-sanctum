<?php

declare(strict_types=1);

namespace App\Application\Sales\SalesReturn\Actions;

use App\Domain\Sales\SalesReturn\Repositories\SalesReturnRepositoryInterface;
use App\Domain\Sales\SalesReturn\Services\SalesReturnDomainService;

class DeleteSalesReturnAction
{
    public function __construct(
        private readonly SalesReturnRepositoryInterface $repository,
        private readonly SalesReturnDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
