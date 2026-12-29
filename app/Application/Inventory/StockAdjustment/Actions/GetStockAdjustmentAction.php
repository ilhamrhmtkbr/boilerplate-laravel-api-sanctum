<?php

declare(strict_types=1);

namespace App\Application\Inventory\StockAdjustment\Actions;

use App\Domain\Inventory\StockAdjustment\Entities\StockAdjustment;
use App\Domain\Inventory\StockAdjustment\Repositories\StockAdjustmentRepositoryInterface;

class GetStockAdjustmentAction
{
    public function __construct(
        private readonly StockAdjustmentRepositoryInterface $repository,
    ) {}

    public function handle(int $id): StockAdjustment
    {
        return $this->repository->findOrFail($id);
    }
}
