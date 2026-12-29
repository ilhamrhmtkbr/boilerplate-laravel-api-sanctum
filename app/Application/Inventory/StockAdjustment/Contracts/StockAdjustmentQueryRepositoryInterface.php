<?php

declare(strict_types=1);

namespace App\Application\Inventory\StockAdjustment\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface StockAdjustmentQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Inventory\StockAdjustment\Entities\StockAdjustment> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
