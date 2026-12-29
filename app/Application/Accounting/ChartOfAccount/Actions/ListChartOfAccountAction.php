<?php

declare(strict_types=1);

namespace App\Application\Accounting\ChartOfAccount\Actions;

use App\Application\Accounting\ChartOfAccount\Contracts\ChartOfAccountQueryRepositoryInterface;
use App\Application\Accounting\ChartOfAccount\Queries\ListChartOfAccountQuery;
use App\Application\Shared\DTOs\PaginatedResult;

class ListChartOfAccountAction
{
    public function __construct(
        private readonly ChartOfAccountQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Accounting\ChartOfAccount\Entities\ChartOfAccount> */
    public function handle(ListChartOfAccountQuery $query): PaginatedResult
    {
        return $this->queries->paginate($query->criteria);
    }
}
