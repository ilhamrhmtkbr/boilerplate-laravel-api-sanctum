<?php

declare(strict_types=1);

namespace App\Application\Sales\Customer\Actions;

use App\Application\Sales\Customer\Contracts\CustomerQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListCustomerAction
{
    public function __construct(
        private readonly CustomerQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Sales\Customer\Entities\Customer> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
