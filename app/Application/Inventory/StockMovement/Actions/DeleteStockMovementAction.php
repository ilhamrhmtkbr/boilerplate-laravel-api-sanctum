<?php

declare(strict_types=1);

namespace App\Application\Inventory\StockMovement\Actions;

use App\Domain\Inventory\StockMovement\Repositories\StockMovementRepositoryInterface;
use App\Domain\Inventory\StockMovement\Services\StockMovementDomainService;

class DeleteStockMovementAction
{
    public function __construct(
        private readonly StockMovementRepositoryInterface $repository,
        private readonly StockMovementDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
