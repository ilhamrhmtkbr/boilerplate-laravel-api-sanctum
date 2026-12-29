<?php

declare(strict_types=1);

namespace App\Application\Project\ProjectMilestone\Actions;

use App\Application\Project\ProjectMilestone\DTOs\ProjectMilestoneData;
use App\Domain\Project\ProjectMilestone\Entities\ProjectMilestone;
use App\Domain\Project\ProjectMilestone\Repositories\ProjectMilestoneRepositoryInterface;
use App\Domain\Project\ProjectMilestone\Services\ProjectMilestoneDomainService;

class UpdateProjectMilestoneAction
{
    public function __construct(
        private readonly ProjectMilestoneRepositoryInterface $repository,
        private readonly ProjectMilestoneDomainService $service,
    ) {}

    public function handle(int $id, ProjectMilestoneData $data): ProjectMilestone
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
