<?php

declare(strict_types=1);

namespace App\Application\Sales\SalesOrderItem\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface SalesOrderItemQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Sales\SalesOrderItem\Entities\SalesOrderItem> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
