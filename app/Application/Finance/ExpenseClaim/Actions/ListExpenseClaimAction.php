<?php

declare(strict_types=1);

namespace App\Application\Finance\ExpenseClaim\Actions;

use App\Application\Finance\ExpenseClaim\Contracts\ExpenseClaimQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListExpenseClaimAction
{
    public function __construct(
        private readonly ExpenseClaimQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Finance\ExpenseClaim\Entities\ExpenseClaim> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
