<?php

declare(strict_types=1);

namespace App\Application\Inventory\StockOpname\Actions;

use App\Application\Inventory\StockOpname\DTOs\StockOpnameData;
use App\Domain\Inventory\StockOpname\Entities\StockOpname;
use App\Domain\Inventory\StockOpname\Repositories\StockOpnameRepositoryInterface;
use App\Domain\Inventory\StockOpname\Services\StockOpnameDomainService;

class UpdateStockOpnameAction
{
    public function __construct(
        private readonly StockOpnameRepositoryInterface $repository,
        private readonly StockOpnameDomainService $service,
    ) {}

    public function handle(int $id, StockOpnameData $data): StockOpname
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
