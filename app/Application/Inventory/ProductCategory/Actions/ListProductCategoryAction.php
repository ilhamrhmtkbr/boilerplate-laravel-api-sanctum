<?php

declare(strict_types=1);

namespace App\Application\Inventory\ProductCategory\Actions;

use App\Application\Inventory\ProductCategory\Contracts\ProductCategoryQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListProductCategoryAction
{
    public function __construct(
        private readonly ProductCategoryQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Inventory\ProductCategory\Entities\ProductCategory> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
