<?php

declare(strict_types=1);

namespace App\Application\Accounting\TrialBalance\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface TrialBalanceQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Accounting\TrialBalance\Entities\TrialBalance> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
