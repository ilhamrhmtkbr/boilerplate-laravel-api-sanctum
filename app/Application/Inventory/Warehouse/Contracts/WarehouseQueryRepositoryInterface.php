<?php

declare(strict_types=1);

namespace App\Application\Inventory\Warehouse\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface WarehouseQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Inventory\Warehouse\Entities\Warehouse> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
