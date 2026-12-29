<?php

declare(strict_types=1);

namespace App\Application\Sales\SalesReturn\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface SalesReturnQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Sales\SalesReturn\Entities\SalesReturn> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
