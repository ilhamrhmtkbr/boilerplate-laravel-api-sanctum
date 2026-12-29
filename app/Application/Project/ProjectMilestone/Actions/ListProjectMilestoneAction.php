<?php

declare(strict_types=1);

namespace App\Application\Project\ProjectMilestone\Actions;

use App\Application\Project\ProjectMilestone\Contracts\ProjectMilestoneQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListProjectMilestoneAction
{
    public function __construct(
        private readonly ProjectMilestoneQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Project\ProjectMilestone\Entities\ProjectMilestone> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
