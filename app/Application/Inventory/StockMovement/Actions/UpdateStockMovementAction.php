<?php

declare(strict_types=1);

namespace App\Application\Inventory\StockMovement\Actions;

use App\Application\Inventory\StockMovement\DTOs\StockMovementData;
use App\Domain\Inventory\StockMovement\Entities\StockMovement;
use App\Domain\Inventory\StockMovement\Repositories\StockMovementRepositoryInterface;
use App\Domain\Inventory\StockMovement\Services\StockMovementDomainService;

class UpdateStockMovementAction
{
    public function __construct(
        private readonly StockMovementRepositoryInterface $repository,
        private readonly StockMovementDomainService $service,
    ) {}

    public function handle(int $id, StockMovementData $data): StockMovement
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
