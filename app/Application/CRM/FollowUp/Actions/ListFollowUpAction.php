<?php

declare(strict_types=1);

namespace App\Application\CRM\FollowUp\Actions;

use App\Application\CRM\FollowUp\Contracts\FollowUpQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListFollowUpAction
{
    public function __construct(
        private readonly FollowUpQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\CRM\FollowUp\Entities\FollowUp> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
