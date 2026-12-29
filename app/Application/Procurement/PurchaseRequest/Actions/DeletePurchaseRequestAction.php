<?php

declare(strict_types=1);

namespace App\Application\Procurement\PurchaseRequest\Actions;

use App\Domain\Procurement\PurchaseRequest\Repositories\PurchaseRequestRepositoryInterface;
use App\Domain\Procurement\PurchaseRequest\Services\PurchaseRequestDomainService;

class DeletePurchaseRequestAction
{
    public function __construct(
        private readonly PurchaseRequestRepositoryInterface $repository,
        private readonly PurchaseRequestDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
