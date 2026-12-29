<?php

declare(strict_types=1);

namespace App\Application\Finance\Currency\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface CurrencyQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Finance\Currency\Entities\Currency> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
