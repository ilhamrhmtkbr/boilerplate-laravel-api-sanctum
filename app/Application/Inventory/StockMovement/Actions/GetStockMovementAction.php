<?php

declare(strict_types=1);

namespace App\Application\Inventory\StockMovement\Actions;

use App\Domain\Inventory\StockMovement\Entities\StockMovement;
use App\Domain\Inventory\StockMovement\Repositories\StockMovementRepositoryInterface;

class GetStockMovementAction
{
    public function __construct(
        private readonly StockMovementRepositoryInterface $repository,
    ) {}

    public function handle(int $id): StockMovement
    {
        return $this->repository->findOrFail($id);
    }
}
