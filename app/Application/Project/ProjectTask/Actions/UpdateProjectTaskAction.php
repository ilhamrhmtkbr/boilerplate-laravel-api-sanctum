<?php

declare(strict_types=1);

namespace App\Application\Project\ProjectTask\Actions;

use App\Application\Project\ProjectTask\DTOs\ProjectTaskData;
use App\Domain\Project\ProjectTask\Entities\ProjectTask;
use App\Domain\Project\ProjectTask\Repositories\ProjectTaskRepositoryInterface;
use App\Domain\Project\ProjectTask\Services\ProjectTaskDomainService;

class UpdateProjectTaskAction
{
    public function __construct(
        private readonly ProjectTaskRepositoryInterface $repository,
        private readonly ProjectTaskDomainService $service,
    ) {}

    public function handle(int $id, ProjectTaskData $data): ProjectTask
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
