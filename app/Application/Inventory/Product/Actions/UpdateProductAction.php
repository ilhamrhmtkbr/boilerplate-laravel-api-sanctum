<?php

declare(strict_types=1);

namespace App\Application\Inventory\Product\Actions;

use App\Application\Inventory\Product\DTOs\ProductData;
use App\Domain\Inventory\Product\Entities\Product;
use App\Domain\Inventory\Product\Repositories\ProductRepositoryInterface;
use App\Domain\Inventory\Product\Services\ProductDomainService;

class UpdateProductAction
{
    public function __construct(
        private readonly ProductRepositoryInterface $repository,
        private readonly ProductDomainService $service,
    ) {}

    public function handle(int $id, ProductData $data): Product
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
