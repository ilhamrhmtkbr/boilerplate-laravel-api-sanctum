<?php

declare(strict_types=1);

namespace App\Application\Finance\Invoice\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface InvoiceQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Finance\Invoice\Entities\Invoice> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
