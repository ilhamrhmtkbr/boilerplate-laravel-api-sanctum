<?php

declare(strict_types=1);

namespace App\Application\Accounting\ClosingEntry\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface ClosingEntryQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Accounting\ClosingEntry\Entities\ClosingEntry> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
