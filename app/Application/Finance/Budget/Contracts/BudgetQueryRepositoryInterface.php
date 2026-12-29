<?php

declare(strict_types=1);

namespace App\Application\Finance\Budget\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface BudgetQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Finance\Budget\Entities\Budget> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
