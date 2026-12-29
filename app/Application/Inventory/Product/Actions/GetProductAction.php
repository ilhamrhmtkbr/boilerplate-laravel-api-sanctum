<?php

declare(strict_types=1);

namespace App\Application\Inventory\Product\Actions;

use App\Domain\Inventory\Product\Entities\Product;
use App\Domain\Inventory\Product\Repositories\ProductRepositoryInterface;

class GetProductAction
{
    public function __construct(
        private readonly ProductRepositoryInterface $repository,
    ) {}

    public function handle(int $id): Product
    {
        return $this->repository->findOrFail($id);
    }
}
