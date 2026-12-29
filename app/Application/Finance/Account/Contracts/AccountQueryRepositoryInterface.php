<?php

declare(strict_types=1);

namespace App\Application\Finance\Account\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface AccountQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Finance\Account\Entities\Account> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
