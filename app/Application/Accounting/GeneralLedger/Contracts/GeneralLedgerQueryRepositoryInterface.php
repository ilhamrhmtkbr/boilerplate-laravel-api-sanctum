<?php

declare(strict_types=1);

namespace App\Application\Accounting\GeneralLedger\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface GeneralLedgerQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Accounting\GeneralLedger\Entities\GeneralLedger> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
