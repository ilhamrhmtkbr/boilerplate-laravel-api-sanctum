<?php

declare(strict_types=1);

namespace App\Application\Finance\BankAccount\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface BankAccountQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Finance\BankAccount\Entities\BankAccount> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
