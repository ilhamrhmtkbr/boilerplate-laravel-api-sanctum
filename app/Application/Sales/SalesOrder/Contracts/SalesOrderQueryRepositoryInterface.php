<?php

declare(strict_types=1);

namespace App\Application\Sales\SalesOrder\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface SalesOrderQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Sales\SalesOrder\Entities\SalesOrder> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
