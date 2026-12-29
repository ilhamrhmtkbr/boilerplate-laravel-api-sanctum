<?php

declare(strict_types=1);

namespace App\Application\Finance\ExpenseClaim\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface ExpenseClaimQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Finance\ExpenseClaim\Entities\ExpenseClaim> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
