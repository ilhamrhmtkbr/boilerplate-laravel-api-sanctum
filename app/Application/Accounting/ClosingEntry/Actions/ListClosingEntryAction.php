<?php

declare(strict_types=1);

namespace App\Application\Accounting\ClosingEntry\Actions;

use App\Application\Accounting\ClosingEntry\Contracts\ClosingEntryQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListClosingEntryAction
{
    public function __construct(
        private readonly ClosingEntryQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Accounting\ClosingEntry\Entities\ClosingEntry> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
