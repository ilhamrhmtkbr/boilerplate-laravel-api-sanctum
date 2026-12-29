<?php

declare(strict_types=1);

namespace App\Application\Finance\Currency\Actions;

use App\Application\Finance\Currency\Contracts\CurrencyQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListCurrencyAction
{
    public function __construct(
        private readonly CurrencyQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Finance\Currency\Entities\Currency> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
