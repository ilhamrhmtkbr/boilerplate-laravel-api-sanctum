<?php

declare(strict_types=1);

namespace App\Application\Project\ProjectMilestone\Actions;

use App\Domain\Project\ProjectMilestone\Repositories\ProjectMilestoneRepositoryInterface;
use App\Domain\Project\ProjectMilestone\Services\ProjectMilestoneDomainService;

class DeleteProjectMilestoneAction
{
    public function __construct(
        private readonly ProjectMilestoneRepositoryInterface $repository,
        private readonly ProjectMilestoneDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
