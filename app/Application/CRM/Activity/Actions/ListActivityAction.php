<?php

declare(strict_types=1);

namespace App\Application\CRM\Activity\Actions;

use App\Application\CRM\Activity\Contracts\ActivityQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListActivityAction
{
    public function __construct(
        private readonly ActivityQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\CRM\Activity\Entities\Activity> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
