<?php

declare(strict_types=1);

namespace App\Application\Procurement\GoodsReceipt\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface GoodsReceiptQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Procurement\GoodsReceipt\Entities\GoodsReceipt> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
