<?php

declare(strict_types=1);

namespace App\Application\Finance\Budget\Actions;

use App\Application\Finance\Budget\Contracts\BudgetQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListBudgetAction
{
    public function __construct(
        private readonly BudgetQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Finance\Budget\Entities\Budget> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
