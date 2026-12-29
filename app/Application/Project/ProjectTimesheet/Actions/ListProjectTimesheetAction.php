<?php

declare(strict_types=1);

namespace App\Application\Project\ProjectTimesheet\Actions;

use App\Application\Project\ProjectTimesheet\Contracts\ProjectTimesheetQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListProjectTimesheetAction
{
    public function __construct(
        private readonly ProjectTimesheetQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Project\ProjectTimesheet\Entities\ProjectTimesheet> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
