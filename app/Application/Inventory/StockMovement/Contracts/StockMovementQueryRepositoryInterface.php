<?php

declare(strict_types=1);

namespace App\Application\Inventory\StockMovement\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface StockMovementQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Inventory\StockMovement\Entities\StockMovement> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
