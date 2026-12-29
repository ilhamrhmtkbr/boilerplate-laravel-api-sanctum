<?php

declare(strict_types=1);

namespace App\Application\Finance\TaxRate\Actions;

use App\Application\Finance\TaxRate\Contracts\TaxRateQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListTaxRateAction
{
    public function __construct(
        private readonly TaxRateQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Finance\TaxRate\Entities\TaxRate> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
