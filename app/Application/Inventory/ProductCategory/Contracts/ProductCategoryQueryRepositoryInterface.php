<?php

declare(strict_types=1);

namespace App\Application\Inventory\ProductCategory\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface ProductCategoryQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Inventory\ProductCategory\Entities\ProductCategory> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
