<?php

declare(strict_types=1);

namespace App\Application\Project\ProjectMilestone\Actions;

use App\Domain\Project\ProjectMilestone\Entities\ProjectMilestone;
use App\Domain\Project\ProjectMilestone\Repositories\ProjectMilestoneRepositoryInterface;

class GetProjectMilestoneAction
{
    public function __construct(
        private readonly ProjectMilestoneRepositoryInterface $repository,
    ) {}

    public function handle(int $id): ProjectMilestone
    {
        return $this->repository->findOrFail($id);
    }
}
