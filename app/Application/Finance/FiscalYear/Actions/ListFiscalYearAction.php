<?php

declare(strict_types=1);

namespace App\Application\Finance\FiscalYear\Actions;

use App\Application\Finance\FiscalYear\Contracts\FiscalYearQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListFiscalYearAction
{
    public function __construct(
        private readonly FiscalYearQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Finance\FiscalYear\Entities\FiscalYear> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
