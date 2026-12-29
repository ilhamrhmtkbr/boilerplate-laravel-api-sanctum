<?php

declare(strict_types=1);

namespace App\Application\Inventory\Product\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface ProductQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Inventory\Product\Entities\Product> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
