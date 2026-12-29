<?php

declare(strict_types=1);

namespace App\Application\Inventory\ProductCategory\Actions;

use App\Domain\Inventory\ProductCategory\Repositories\ProductCategoryRepositoryInterface;
use App\Domain\Inventory\ProductCategory\Services\ProductCategoryDomainService;

class DeleteProductCategoryAction
{
    public function __construct(
        private readonly ProductCategoryRepositoryInterface $repository,
        private readonly ProductCategoryDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
