<?php

declare(strict_types=1);

namespace App\Application\CRM\Lead\Actions;

use App\Application\CRM\Lead\Contracts\LeadQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListLeadAction
{
    public function __construct(
        private readonly LeadQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\CRM\Lead\Entities\Lead> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
