<?php

declare(strict_types=1);

namespace App\Application\Procurement\PurchaseOrder\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface PurchaseOrderQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Procurement\PurchaseOrder\Entities\PurchaseOrder> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
