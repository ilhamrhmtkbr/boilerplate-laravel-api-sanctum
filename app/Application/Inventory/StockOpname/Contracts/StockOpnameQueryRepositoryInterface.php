<?php

declare(strict_types=1);

namespace App\Application\Inventory\StockOpname\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface StockOpnameQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Inventory\StockOpname\Entities\StockOpname> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
