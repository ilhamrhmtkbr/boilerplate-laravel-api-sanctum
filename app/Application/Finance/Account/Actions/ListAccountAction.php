<?php

declare(strict_types=1);

namespace App\Application\Finance\Account\Actions;

use App\Application\Finance\Account\Contracts\AccountQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListAccountAction
{
    public function __construct(
        private readonly AccountQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Finance\Account\Entities\Account> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
