<?php

declare(strict_types=1);

namespace App\Application\Inventory\ProductCategory\Actions;

use App\Domain\Inventory\ProductCategory\Entities\ProductCategory;
use App\Domain\Inventory\ProductCategory\Repositories\ProductCategoryRepositoryInterface;

class GetProductCategoryAction
{
    public function __construct(
        private readonly ProductCategoryRepositoryInterface $repository,
    ) {}

    public function handle(int $id): ProductCategory
    {
        return $this->repository->findOrFail($id);
    }
}
