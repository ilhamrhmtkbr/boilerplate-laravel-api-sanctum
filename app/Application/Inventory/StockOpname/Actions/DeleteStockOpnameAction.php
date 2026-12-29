<?php

declare(strict_types=1);

namespace App\Application\Inventory\StockOpname\Actions;

use App\Domain\Inventory\StockOpname\Repositories\StockOpnameRepositoryInterface;
use App\Domain\Inventory\StockOpname\Services\StockOpnameDomainService;

class DeleteStockOpnameAction
{
    public function __construct(
        private readonly StockOpnameRepositoryInterface $repository,
        private readonly StockOpnameDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
