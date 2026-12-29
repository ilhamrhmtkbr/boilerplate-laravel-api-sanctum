<?php

declare(strict_types=1);

namespace App\Application\Finance\JournalEntry\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface JournalEntryQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Finance\JournalEntry\Entities\JournalEntry> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
