<?php

declare(strict_types=1);

namespace App\Application\Inventory\ProductCategory\Actions;

use App\Application\Inventory\ProductCategory\DTOs\ProductCategoryData;
use App\Domain\Inventory\ProductCategory\Entities\ProductCategory;
use App\Domain\Inventory\ProductCategory\Repositories\ProductCategoryRepositoryInterface;
use App\Domain\Inventory\ProductCategory\Services\ProductCategoryDomainService;

class UpdateProductCategoryAction
{
    public function __construct(
        private readonly ProductCategoryRepositoryInterface $repository,
        private readonly ProductCategoryDomainService $service,
    ) {}

    public function handle(int $id, ProductCategoryData $data): ProductCategory
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
