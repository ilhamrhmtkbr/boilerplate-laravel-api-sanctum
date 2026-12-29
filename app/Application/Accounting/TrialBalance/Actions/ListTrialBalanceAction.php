<?php

declare(strict_types=1);

namespace App\Application\Accounting\TrialBalance\Actions;

use App\Application\Accounting\TrialBalance\Contracts\TrialBalanceQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListTrialBalanceAction
{
    public function __construct(
        private readonly TrialBalanceQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Accounting\TrialBalance\Entities\TrialBalance> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
