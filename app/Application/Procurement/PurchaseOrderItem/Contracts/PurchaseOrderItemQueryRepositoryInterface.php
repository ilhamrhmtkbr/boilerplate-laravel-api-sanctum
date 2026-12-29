<?php

declare(strict_types=1);

namespace App\Application\Procurement\PurchaseOrderItem\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface PurchaseOrderItemQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Procurement\PurchaseOrderItem\Entities\PurchaseOrderItem> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
