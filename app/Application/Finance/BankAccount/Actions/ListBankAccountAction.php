<?php

declare(strict_types=1);

namespace App\Application\Finance\BankAccount\Actions;

use App\Application\Finance\BankAccount\Contracts\BankAccountQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListBankAccountAction
{
    public function __construct(
        private readonly BankAccountQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Finance\BankAccount\Entities\BankAccount> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
