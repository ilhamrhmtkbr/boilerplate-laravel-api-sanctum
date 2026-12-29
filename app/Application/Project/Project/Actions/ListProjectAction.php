<?php

declare(strict_types=1);

namespace App\Application\Project\Project\Actions;

use App\Application\Project\Project\Contracts\ProjectQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListProjectAction
{
    public function __construct(
        private readonly ProjectQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Project\Project\Entities\Project> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
