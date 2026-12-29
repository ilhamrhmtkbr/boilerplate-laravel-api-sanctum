<?php

declare(strict_types=1);

namespace App\Application\Procurement\PurchaseReturn\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface PurchaseReturnQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Procurement\PurchaseReturn\Entities\PurchaseReturn> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
