<?php

declare(strict_types=1);

namespace App\Application\Inventory\StockAdjustment\Actions;

use App\Domain\Inventory\StockAdjustment\Repositories\StockAdjustmentRepositoryInterface;
use App\Domain\Inventory\StockAdjustment\Services\StockAdjustmentDomainService;

class DeleteStockAdjustmentAction
{
    public function __construct(
        private readonly StockAdjustmentRepositoryInterface $repository,
        private readonly StockAdjustmentDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
