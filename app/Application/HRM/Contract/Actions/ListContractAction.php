<?php

declare(strict_types=1);

namespace App\Application\HRM\Contract\Actions;

use App\Application\HRM\Contract\Contracts\ContractQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListContractAction
{
    public function __construct(
        private readonly ContractQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\HRM\Contract\Entities\Contract> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
