<?php

declare(strict_types=1);

namespace App\Application\Inventory\StockAdjustment\Actions;

use App\Application\Inventory\StockAdjustment\DTOs\StockAdjustmentData;
use App\Domain\Inventory\StockAdjustment\Entities\StockAdjustment;
use App\Domain\Inventory\StockAdjustment\Repositories\StockAdjustmentRepositoryInterface;
use App\Domain\Inventory\StockAdjustment\Services\StockAdjustmentDomainService;

class UpdateStockAdjustmentAction
{
    public function __construct(
        private readonly StockAdjustmentRepositoryInterface $repository,
        private readonly StockAdjustmentDomainService $service,
    ) {}

    public function handle(int $id, StockAdjustmentData $data): StockAdjustment
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
