<?php

declare(strict_types=1);

namespace App\Application\Sales\Quotation\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface QuotationQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Sales\Quotation\Entities\Quotation> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
