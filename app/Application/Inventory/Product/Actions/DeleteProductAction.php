<?php

declare(strict_types=1);

namespace App\Application\Inventory\Product\Actions;

use App\Domain\Inventory\Product\Repositories\ProductRepositoryInterface;
use App\Domain\Inventory\Product\Services\ProductDomainService;

class DeleteProductAction
{
    public function __construct(
        private readonly ProductRepositoryInterface $repository,
        private readonly ProductDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
