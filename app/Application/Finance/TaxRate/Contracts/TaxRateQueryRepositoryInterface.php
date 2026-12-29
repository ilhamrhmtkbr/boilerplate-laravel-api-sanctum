<?php

declare(strict_types=1);

namespace App\Application\Finance\TaxRate\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface TaxRateQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Finance\TaxRate\Entities\TaxRate> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
