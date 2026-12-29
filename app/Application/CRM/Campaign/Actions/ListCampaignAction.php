<?php

declare(strict_types=1);

namespace App\Application\CRM\Campaign\Actions;

use App\Application\CRM\Campaign\Contracts\CampaignQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListCampaignAction
{
    public function __construct(
        private readonly CampaignQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\CRM\Campaign\Entities\Campaign> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
