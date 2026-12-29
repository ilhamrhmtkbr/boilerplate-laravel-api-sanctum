<?php

declare(strict_types=1);

namespace App\Application\Project\ProjectMember\Actions;

use App\Domain\Project\ProjectMember\Entities\ProjectMember;
use App\Domain\Project\ProjectMember\Repositories\ProjectMemberRepositoryInterface;

class GetProjectMemberAction
{
    public function __construct(
        private readonly ProjectMemberRepositoryInterface $repository,
    ) {}

    public function handle(int $id): ProjectMember
    {
        return $this->repository->findOrFail($id);
    }
}
