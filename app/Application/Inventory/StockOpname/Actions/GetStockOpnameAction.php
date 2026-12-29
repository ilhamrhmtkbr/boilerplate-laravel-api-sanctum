<?php

declare(strict_types=1);

namespace App\Application\Inventory\StockOpname\Actions;

use App\Domain\Inventory\StockOpname\Entities\StockOpname;
use App\Domain\Inventory\StockOpname\Repositories\StockOpnameRepositoryInterface;

class GetStockOpnameAction
{
    public function __construct(
        private readonly StockOpnameRepositoryInterface $repository,
    ) {}

    public function handle(int $id): StockOpname
    {
        return $this->repository->findOrFail($id);
    }
}
