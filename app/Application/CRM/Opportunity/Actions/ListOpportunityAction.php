<?php

declare(strict_types=1);

namespace App\Application\CRM\Opportunity\Actions;

use App\Application\CRM\Opportunity\Contracts\OpportunityQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListOpportunityAction
{
    public function __construct(
        private readonly OpportunityQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\CRM\Opportunity\Entities\Opportunity> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
