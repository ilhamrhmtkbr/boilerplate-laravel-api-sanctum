<?php

declare(strict_types=1);

namespace App\Application\Procurement\PurchaseReturn\Actions;

use App\Domain\Procurement\PurchaseReturn\Repositories\PurchaseReturnRepositoryInterface;
use App\Domain\Procurement\PurchaseReturn\Services\PurchaseReturnDomainService;

class DeletePurchaseReturnAction
{
    public function __construct(
        private readonly PurchaseReturnRepositoryInterface $repository,
        private readonly PurchaseReturnDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
