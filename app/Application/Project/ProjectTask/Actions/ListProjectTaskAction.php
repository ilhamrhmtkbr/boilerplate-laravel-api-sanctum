<?php

declare(strict_types=1);

namespace App\Application\Project\ProjectTask\Actions;

use App\Application\Project\ProjectTask\Contracts\ProjectTaskQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListProjectTaskAction
{
    public function __construct(
        private readonly ProjectTaskQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Project\ProjectTask\Entities\ProjectTask> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
