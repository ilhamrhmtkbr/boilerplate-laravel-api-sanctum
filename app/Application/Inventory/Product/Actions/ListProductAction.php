<?php

declare(strict_types=1);

namespace App\Application\Inventory\Product\Actions;

use App\Application\Inventory\Product\Contracts\ProductQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListProductAction
{
    public function __construct(
        private readonly ProductQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Inventory\Product\Entities\Product> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
