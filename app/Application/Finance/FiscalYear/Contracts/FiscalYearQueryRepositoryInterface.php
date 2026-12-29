<?php

declare(strict_types=1);

namespace App\Application\Finance\FiscalYear\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface FiscalYearQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Finance\FiscalYear\Entities\FiscalYear> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
