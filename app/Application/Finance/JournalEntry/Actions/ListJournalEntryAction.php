<?php

declare(strict_types=1);

namespace App\Application\Finance\JournalEntry\Actions;

use App\Application\Finance\JournalEntry\Contracts\JournalEntryQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListJournalEntryAction
{
    public function __construct(
        private readonly JournalEntryQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Finance\JournalEntry\Entities\JournalEntry> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
