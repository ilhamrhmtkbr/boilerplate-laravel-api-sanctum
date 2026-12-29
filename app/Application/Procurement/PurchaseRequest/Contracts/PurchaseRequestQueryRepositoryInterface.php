<?php

declare(strict_types=1);

namespace App\Application\Procurement\PurchaseRequest\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface PurchaseRequestQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Procurement\PurchaseRequest\Entities\PurchaseRequest> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
