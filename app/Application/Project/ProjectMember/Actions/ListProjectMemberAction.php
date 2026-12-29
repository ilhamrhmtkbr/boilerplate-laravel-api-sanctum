<?php

declare(strict_types=1);

namespace App\Application\Project\ProjectMember\Actions;

use App\Application\Project\ProjectMember\Contracts\ProjectMemberQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListProjectMemberAction
{
    public function __construct(
        private readonly ProjectMemberQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Project\ProjectMember\Entities\ProjectMember> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
